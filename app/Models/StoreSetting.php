<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'store_name',
    'store_phone',
    'store_address',
    'receipt_footer',
    'receipt_paper_size',
])]
class StoreSetting extends Model
{
    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'store_name' => config('app.name', 'Kasir Toko'),
            'receipt_paper_size' => '58mm',
        ]);
    }
}
