<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'store_name',
    'store_phone',
    'store_address',
    'receipt_footer',
])]
class StoreSetting extends Model
{
    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'store_name' => config('app.name', 'Kasir Toko'),
        ]);
    }
}
