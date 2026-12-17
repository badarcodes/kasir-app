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
                'store_name' => 'Toko Kue Manis',
                'store_phone' => '0812-3456-7890',
                'store_address' => 'Jl. Melati Raya No. 18, Jakarta Pusat',
                'receipt_footer' => 'Terima kasih telah berbelanja di Toko Kue Manis. Selamat menikmati!',
                'receipt_paper_size' => '58mm',
            ]
        );
    }
}
