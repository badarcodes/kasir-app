<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->decimal('purchase_price', 15, 2)->default(0)->after('product_name');
        });

        // Backfill historical purchase_price for any existing transaction_items
        DB::statement('
            UPDATE transaction_items ti
            INNER JOIN products p ON p.id = ti.product_id
            SET ti.purchase_price = p.purchase_price
            WHERE ti.purchase_price = 0
        ');

        Schema::table('store_settings', function (Blueprint $table) {
            $table->string('receipt_paper_size', 10)->default('58mm')->after('receipt_footer');
        });
    }

    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropColumn('purchase_price');
        });

        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn('receipt_paper_size');
        });
    }
};
