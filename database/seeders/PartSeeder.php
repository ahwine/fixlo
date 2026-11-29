<?php

namespace Database\Seeders;

use App\Models\Part;
use Illuminate\Database\Seeder;

class PartSeeder extends Seeder
{
    public function run(): void
    {
        $parts = [
            ['name' => 'Baterai Pengganti OEM + Strip Perekat', 'slug' => 'baterai-pengganti-oem', 'description' => 'Sel baterai lithium-ion baru sesuai kapasitas bawaan lengkap dengan strip perekat.', 'is_active' => true],
            ['name' => 'Modul Sub-Board Port USB-C', 'slug' => 'modul-port-usb-c', 'description' => 'Papan sirkuit kecil bagian bawah yang memuat konektor USB-C dan mikrofon.', 'is_active' => true],
            ['name' => 'Modul Layar Pengganti (Display Assembly)', 'slug' => 'modul-layar-pengganti', 'description' => 'Panel layar LCD/OLED lengkap dengan digitizer sentuh.', 'is_active' => true],
            ['name' => 'Perekat Seal Tahan Air / Bezel Layar', 'slug' => 'perekat-seal-layar', 'description' => 'Lem bingkai precut untuk merapatkan kembali layar atau penutup belakang.', 'is_active' => true],
            ['name' => 'Pasta Termal Non-Konduktif', 'slug' => 'pasta-termal-non-konduktif', 'description' => 'Senyawa penghantar panas baru untuk prosesor dan GPU laptop.', 'is_active' => true],
            ['name' => 'Baterai Laptop Internal OEM', 'slug' => 'baterai-laptop-internal', 'description' => 'Paket baterai internal multi-cell yang terhubung melalui soket kabel ke motherboard.', 'is_active' => true],
        ];

        foreach ($parts as $part) {
            Part::updateOrCreate(['slug' => $part['slug']], $part);
        }
    }
}
