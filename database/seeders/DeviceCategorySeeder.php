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
                'description' => 'Panduan ganti baterai, layar, dan port pengisian untuk smartphone Android maupun iPhone.',
                'is_active' => true,
            ],
            [
                'name' => 'Tablet',
                'slug' => 'tablet',
                'description' => 'Panduan perbaikan baterai, layar sentuh, dan port pengisian untuk iPad maupun tablet Android.',
                'is_active' => true,
            ],
            [
                'name' => 'Laptop & PC',
                'slug' => 'laptop-pc',
                'description' => 'Panduan pembersihan kipas, penggantian pasta termal, baterai, RAM, SSD, hingga perawatan desktop PC.',
                'is_active' => true,
            ],
            [
                'name' => 'Mac',
                'slug' => 'mac',
                'description' => 'Panduan servis khusus ekosistem MacBook Air, MacBook Pro, iMac, dan Mac mini/Studio.',
                'is_active' => true,
            ],
            [
                'name' => 'Console',
                'slug' => 'console',
                'description' => 'Panduan pembersihan debu, perbaikan drift stik, serta perawatan sistem pendingin konsol game.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DeviceCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
