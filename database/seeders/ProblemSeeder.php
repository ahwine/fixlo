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
        $categories = DeviceCategory::pluck('id', 'slug');

        $problems = [
            [
                'device_category_id' => $categories['handphone'],
                'name' => 'Baterai cepat habis atau mati mendadak',
                'slug' => 'hp-baterai-cepat-habis',
                'short_description' => 'Persentase baterai turun drastis, perangkat mati di atas 20%, atau baterai mulai terasa menggembung.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['handphone'],
                'name' => 'Tidak bisa mengisi daya atau kabel longgar',
                'slug' => 'hp-tidak-bisa-dicas',
                'short_description' => 'Pengisian daya terputus-putus, sangat lambat, atau indikator pengisian tidak muncul saat kabel terpasang.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['handphone'],
                'name' => 'Layar retak atau sentuhan tidak merespons',
                'slug' => 'hp-layar-bermasalah',
                'short_description' => 'Tampilan bergaris, layar gelap meski mesin menyala, atau area sentuh tidak akurat.',
                'severity_default' => 'high',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['tablet'],
                'name' => 'Layar tablet berkedip atau ghost touch',
                'slug' => 'tablet-layar-berkedip-ghost-touch',
                'short_description' => 'Layar bergerak sendiri tanpa disentuh, berkedip, atau sebagian area tidak merespons sentuhan.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['tablet'],
                'name' => 'Baterai tablet lambat mengisi atau cepat habis',
                'slug' => 'tablet-baterai-drop',
                'short_description' => 'Pengisian daya memakan waktu lebih dari 5 jam atau daya cepat habis saat dipakai ringan.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['laptop-pc'],
                'name' => 'Laptop cepat panas (overheating) dan kipas berisik',
                'slug' => 'laptop-overheating-kipas-berisik',
                'short_description' => 'Suhu bodi sangat panas, performa melambat (throttling), kipas berbunyi keras, atau laptop mati sendiri.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['laptop-pc'],
                'name' => 'Laptop hanya menyala saat charger terpasang',
                'slug' => 'laptop-baterai-tidak-mengisi',
                'short_description' => 'Ikon baterai menunjukkan 0% atau tidak mengisi daya, dan laptop langsung mati saat kabel adaptor dicabut.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['mac'],
                'name' => 'Baterai MacBook cepat habis atau Service Recommended',
                'slug' => 'mac-baterai-service-recommended',
                'short_description' => 'Muncul peringatan Service Recommended di menu baterai atau daya cepat turun.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['laptop-pc'],
                'name' => 'PC desktop panas berlebih atau gagal boot (no display)',
                'slug' => 'pc-panas-atau-no-display',
                'short_description' => 'Kipas PC berputar namun layar monitor gelap, atau suhu prosesor melewati 90 derajat Celcius.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['console'],
                'name' => 'Konsol cepat panas, kipas bising, atau stik analog drift',
                'slug' => 'console-overheat-atau-drift',
                'short_description' => 'Konsol menampilkan peringatan terlalu panas saat bermain atau arah analog bergerak sendiri.',
                'severity_default' => 'medium',
                'is_active' => true,
            ],
        ];

        foreach ($problems as $problem) {
            Problem::updateOrCreate(['slug' => $problem['slug']], $problem);
        }

        $allProblems = Problem::all()->groupBy('device_category_id');
        foreach (Device::all() as $device) {
            $matching = $allProblems->get($device->device_category_id, collect())->pluck('id')->all();
            if (! empty($matching)) {
                $device->problems()->syncWithoutDetaching($matching);
            }
        }
    }
}
