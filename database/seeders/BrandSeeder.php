<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Apple', 'slug' => 'apple', 'website_url' => 'https://www.apple.com/id', 'is_active' => true],
            ['name' => 'Samsung', 'slug' => 'samsung', 'website_url' => 'https://www.samsung.com/id', 'is_active' => true],
            ['name' => 'Xiaomi', 'slug' => 'xiaomi', 'website_url' => 'https://www.mi.co.id', 'is_active' => true],
            ['name' => 'Realme', 'slug' => 'realme', 'website_url' => 'https://www.realme.com/id', 'is_active' => true],
            ['name' => 'ASUS', 'slug' => 'asus', 'website_url' => 'https://www.asus.com/id', 'is_active' => true],
            ['name' => 'Acer', 'slug' => 'acer', 'website_url' => 'https://www.acer.com/id-id', 'is_active' => true],
            ['name' => 'Lenovo', 'slug' => 'lenovo', 'website_url' => 'https://www.lenovo.com/id/in', 'is_active' => true],
            ['name' => 'HP', 'slug' => 'hp', 'website_url' => 'https://www.hp.com/id-id', 'is_active' => true],
            ['name' => 'MSI', 'slug' => 'msi', 'website_url' => 'https://id.msi.com', 'is_active' => true],
            ['name' => 'Dell', 'slug' => 'dell', 'website_url' => 'https://www.dell.com/id', 'is_active' => true],
            ['name' => 'Sony', 'slug' => 'sony', 'website_url' => 'https://www.sony.co.id', 'is_active' => true],
            ['name' => 'Nintendo', 'slug' => 'nintendo', 'website_url' => 'https://www.nintendo.com', 'is_active' => true],
            ['name' => 'Microsoft', 'slug' => 'microsoft', 'website_url' => 'https://www.xbox.com', 'is_active' => true],
            ['name' => 'Valve', 'slug' => 'valve', 'website_url' => 'https://www.steamdeck.com', 'is_active' => true],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(['slug' => $brand['slug']], $brand);
        }
    }
}
