<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DatabaseBackupService
{
    public function generateSqlDump(): string
    {
        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $databaseName = $connection->getDatabaseName();

        $lines = [
            '-- Kasir Toko MySQL Database Backup',
            '-- Database: '.$databaseName,
            '-- Generated at: '.now()->toDateTimeString(),
            '',
            'SET FOREIGN_KEY_CHECKS=0;',
            'SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";',
            '',
        ];

        $tables = $connection->select('SHOW TABLES');

        foreach ($tables as $tableRow) {
            $tableName = (string) array_values((array) $tableRow)[0];
            $escapedTable = '`'.str_replace('`', '``', $tableName).'`';

            $createResult = $connection->selectOne("SHOW CREATE TABLE {$escapedTable}");
            $createArray = (array) $createResult;
            $createSql = $createArray['Create Table'] ?? array_values($createArray)[1] ?? '';

            $lines[] = "-- --------------------------------------------------------";
            $lines[] = "-- Table structure for {$escapedTable}";
            $lines[] = "-- --------------------------------------------------------";
            $lines[] = "DROP TABLE IF EXISTS {$escapedTable};";
            $lines[] = $createSql.';';
            $lines[] = '';

            $rows = $connection->table($tableName)->get();
            if ($rows->isNotEmpty()) {
                $lines[] = "-- Dumping data for {$escapedTable}";
                $columns = array_keys((array) $rows->first());
                $columnList = implode(', ', array_map(
                    fn (string $col) => '`'.str_replace('`', '``', $col).'`',
                    $columns
                ));

                foreach ($rows as $row) {
                    $values = [];
                    foreach ((array) $row as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                        } elseif (is_bool($value)) {
                            $values[] = $value ? '1' : '0';
                        } elseif (is_int($value) || is_float($value)) {
                            $values[] = (string) $value;
                        } else {
                            $values[] = $pdo->quote((string) $value);
                        }
                    }

                    $lines[] = "INSERT INTO {$escapedTable} ({$columnList}) VALUES (".implode(', ', $values).');';
                }

                $lines[] = '';
            }
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';
        $lines[] = '';

        return implode("\n", $lines);
    }
}
