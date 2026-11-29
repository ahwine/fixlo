<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $tools = [
            ['name' => 'Obeng Presisi Phillips #000', 'slug' => 'obeng-phillips-000', 'description' => 'Obeng bintang kecil standar untuk baut internal handphone, tablet, dan casing laptop.', 'is_active' => true],
            ['name' => 'Obeng Pentalobe P2 (0,8 mm)', 'slug' => 'obeng-pentalobe-p2', 'description' => 'Obeng khusus 5-bintang untuk membuka baut bawah iPhone.', 'is_active' => true],
            ['name' => 'Obeng Pentalobe P5 (1,2 mm)', 'slug' => 'obeng-pentalobe-p5', 'description' => 'Obeng khusus untuk membuka baut penutup bawah MacBook Air dan MacBook Pro.', 'is_active' => true],
            ['name' => 'Spudger Plastik (Pry Tool)', 'slug' => 'spudger-plastik', 'description' => 'Alat congkel berbahan nilon anti-listrik statis untuk melepas konektor fleksibel baterai dan layar.', 'is_active' => true],
            ['name' => 'Opening Pick Plastik', 'slug' => 'opening-pick-plastik', 'description' => 'Kepingan plastik tipis untuk memotong perekat layar dan membuka klip casing.', 'is_active' => true],
            ['name' => 'Suction Cup (Penghisap Layar)', 'slug' => 'suction-cup', 'description' => 'Karet penghisap untuk mengangkat layar atau kaca belakang secara perlahan.', 'is_active' => true],
            ['name' => 'Pinset Anti-Statik (ESD)', 'slug' => 'pinset-esd', 'description' => 'Pinset ujung presisi untuk memegang baut kecil, menarik strip perekat, atau membersihkan debu port.', 'is_active' => true],
            ['name' => 'Heat Gun / Pengering Rambut', 'slug' => 'heat-gun-hair-dryer', 'description' => 'Pemanas udara ringan untuk melunakkan lem layar atau penutup belakang.', 'is_active' => true],
            ['name' => 'Isopropil Alkohol 99% & Kain Microfiber', 'slug' => 'isopropil-alkohol-99', 'description' => 'Pembersih residu pasta termal lama dan sisa perekat baterai yang cepat menguap.', 'is_active' => true],
            ['name' => 'Kuas Halus / Udara Bertekanan', 'slug' => 'kuas-halus-blower', 'description' => 'Alat pembersih debu pada bilah kipas laptop, kisi heatsink, dan lubang port pengisian.', 'is_active' => true],
        ];

        foreach ($tools as $tool) {
            Tool::updateOrCreate(['slug' => $tool['slug']], $tool);
        }
    }
}
