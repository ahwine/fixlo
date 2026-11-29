<?php

namespace Database\Seeders;

use App\Models\DeviceCategory;
use Illuminate\Database\Seeder;

class DeviceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Handphone',
                'slug' => 'handphone',
                'description' => 'Panduan perbaikan baterai, layar, port pengisian daya, dan diagnosa masalah umum smartphone Android maupun iPhone.',
                'is_active' => true,
            ],
            [
                'name' => 'Tablet',
                'slug' => 'tablet',
                'description' => 'Informasi diagnosa, penggantian baterai, kalibrasi layar sentuh, dan perawatan perangkat tablet.',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop',
                'slug' => 'laptop',
                'description' => 'Panduan pembersihan kipas, penggantian pasta termal, baterai, RAM/SSD, dan penanganan overheating laptop.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DeviceCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
