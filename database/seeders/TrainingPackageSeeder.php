<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrainingPackage;

class TrainingPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => '4x Pertemuan/bulan',
                'price' => 200000.00,
                'description' => '',
            ],
            [
                'name' => '8x Pertemuan/bulan',
                'price' => 350000.00,
                'description' => '',
            ],
            [
                'name' => '12x Pertemuan/bulan',
                'price' => 400000.00,
                'description' => '',
            ],
        ];

        foreach ($packages as $package) {
            TrainingPackage::updateOrCreate(
                ['name' => $package['name']],
                ['price' => $package['price'], 'description' => $package['description']]
            );
        }
    }
}
