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
                'name' => 'Laptop',
                'slug' => 'laptop',
                'description' => 'Panduan pembersihan kipas, penggantian pasta termal, baterai, SSD, dan perawatan laptop Windows.',
                'is_active' => true,
            ],
            [
                'name' => 'PC',
                'slug' => 'pc',
                'description' => 'Panduan perawatan desktop PC, manajemen termal prosesor, PSU, RAM, dan komponen internal.',
                'is_active' => true,
            ],
            [
                'name' => 'Mac',
                'slug' => 'mac',
                'description' => 'Panduan servis khusus ekosistem MacBook Air, MacBook Pro, dan iMac dengan obeng Pentalobe.',
                'is_active' => true,
            ],
            [
                'name' => 'Console',
                'slug' => 'console',
                'description' => 'Panduan pembersihan debu, perbaikan drift stik, serta penggantian thermal pad konsol game.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DeviceCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
