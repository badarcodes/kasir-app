<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('purchase_price_kg', 15, 2)->default(0)->after('selling_price');
            $table->decimal('selling_price_kg', 15, 2)->default(0)->after('purchase_price_kg');
            $table->decimal('stock', 10, 2)->default(0)->change();
            $table->decimal('stock_kg', 10, 2)->default(0)->after('stock');
            $table->decimal('min_stock', 10, 2)->default(5)->change();
        });

        Schema::table('transaction_items', function (Blueprint $table) {
            $table->string('unit', 20)->default('pcs')->after('product_name');
            $table->decimal('quantity', 10, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropColumn('unit');
            $table->integer('quantity')->change();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['purchase_price_kg', 'selling_price_kg', 'stock_kg']);
            $table->integer('stock')->default(0)->change();
            $table->integer('min_stock')->default(5)->change();
        });
    }
};
