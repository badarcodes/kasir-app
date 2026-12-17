<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'sku',
    'name',
    'purchase_price',
    'selling_price',
    'purchase_price_kg',
    'selling_price_kg',
    'stock',
    'stock_kg',
    'min_stock',
    'unit',
    'is_active',
])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'purchase_price_kg' => 'decimal:2',
            'selling_price_kg' => 'decimal:2',
            'stock' => 'decimal:2',
            'stock_kg' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function sellsPerPcs(): bool
    {
        return (float) $this->selling_price > 0;
    }

    public function sellsPerKg(): bool
    {
        return (float) $this->selling_price_kg > 0;
    }

    public function isLowStock(): bool
    {
        $pcsLow = $this->sellsPerPcs() && (float) $this->stock <= (float) $this->min_stock;
        $kgLow = $this->sellsPerKg() && (float) $this->stock_kg <= min(2, (float) $this->min_stock);

        return $pcsLow || $kgLow;
    }

    public static function formatQty(float|int|string $value): string
    {
        $formatted = number_format((float) $value, 2, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}
