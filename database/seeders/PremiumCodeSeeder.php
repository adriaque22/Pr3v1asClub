<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PremiumCode;

class PremiumCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $codes = [
            'PREMIUM-PARTY-2026',
            'VIP-PR3V1AS-CLUB',
            'LEGENDARY-USER-99',
            'FIESTA-INFINITA-XY'
        ];

        foreach ($codes as $code) {
            PremiumCode::updateOrCreate(['code' => $code]);
        }
    }
}
