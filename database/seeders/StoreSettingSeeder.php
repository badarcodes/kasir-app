<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingSeeder extends Seeder
{
    public function run(): void
    {
        StoreSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'store_name' => 'Toko Sejahtera',
                'store_phone' => '0812-3456-7890',
                'store_address' => 'Jl. Merdeka No. 18, Jakarta Pusat',
                'receipt_footer' => 'Terima kasih telah berbelanja. Barang yang sudah dibeli tidak dapat ditukar.',
            ]
        );
    }
}
