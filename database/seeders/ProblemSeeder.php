<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Problem;
use Illuminate\Database\Seeder;

class ProblemSeeder extends Seeder
{
    public function run(): void
    {
        $hp = DeviceCategory::where('slug', 'handphone')->firstOrFail();
        $tablet = DeviceCategory::where('slug', 'tablet')->firstOrFail();
        $laptop = DeviceCategory::where('slug', 'laptop')->firstOrFail();

        $problems = [
            [
                'device_category_id' => $hp->id,
                'name' => 'Baterai cepat habis atau mati mendadak',
                'slug' => 'hp-baterai-cepat-habis',
                'short_description' => 'Persentase baterai turun drastis, perangkat mati di atas 20%, atau baterai mulai terasa menggembung.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $hp->id,
                'name' => 'Tidak bisa mengisi daya atau kabel longgar',
                'slug' => 'hp-tidak-bisa-dicas',
                'short_description' => 'Pengisian daya terputus-putus, sangat lambat, atau indikator pengisian tidak muncul saat kabel terpasang.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $hp->id,
                'name' => 'Layar retak atau sentuhan tidak merespons',
                'slug' => 'hp-layar-bermasalah',
                'short_description' => 'Tampilan bergaris, layar gelap meski mesin menyala, atau area sentuh tidak akurat.',
                'severity_default' => 'high',
                'is_active' => true,
            ],
            [
                'device_category_id' => $tablet->id,
                'name' => 'Layar tablet berkedip atau ghost touch',
                'slug' => 'tablet-layar-berkedip-ghost-touch',
                'short_description' => 'Layar bergerak sendiri tanpa disentuh, berkedip, atau sebagian area tidak merespons sentuhan.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $tablet->id,
                'name' => 'Baterai tablet lambat mengisi atau cepat habis',
                'slug' => 'tablet-baterai-drop',
                'short_description' => 'Pengisian daya memakan waktu lebih dari 5 jam atau daya cepat habis saat dipakai ringan.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $laptop->id,
                'name' => 'Laptop cepat panas (overheating) dan kipas berisik',
                'slug' => 'laptop-overheating-kipas-berisik',
                'short_description' => 'Suhu bodi sangat panas, performa melambat (throttling), kipas berbunyi keras, atau laptop mati sendiri.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $laptop->id,
                'name' => 'Laptop hanya menyala saat charger terpasang',
                'slug' => 'laptop-baterai-tidak-mengisi',
                'short_description' => 'Ikon baterai menunjukkan 0% atau tidak mengisi daya, dan laptop langsung mati saat kabel adaptor dicabut.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
        ];

        foreach ($problems as $problem) {
            Problem::updateOrCreate(['slug' => $problem['slug']], $problem);
        }

        // Hubungkan masalah ke perangkat per kategori
        $allProblems = Problem::all()->groupBy('device_category_id');
        foreach (Device::all() as $device) {
            $matching = $allProblems->get($device->device_category_id, collect())->pluck('id')->all();
            if (! empty($matching)) {
                $device->problems()->syncWithoutDetaching($matching);
            }
        }
    }
}
