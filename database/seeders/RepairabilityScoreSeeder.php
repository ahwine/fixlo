<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\RepairabilityScore;
use Illuminate\Database\Seeder;

class RepairabilityScoreSeeder extends Seeder
{
    public function run(): void
    {
        $scoresBySlug = [
            'iphone-13' => [
                ['component_name' => 'Baterai', 'score' => 7.0, 'reason' => 'Memakai strip perekat tarik, tetapi layar harus dibuka terlebih dahulu.'],
                ['component_name' => 'Layar OLED', 'score' => 6.0, 'reason' => 'Dapat dilepas secara modular, namun perlu pemanas untuk melunakkan lem tahan air.'],
                ['component_name' => 'Port Lightning', 'score' => 4.5, 'reason' => 'Memerlukan pembongkaran beberapa komponen internal terlebih dahulu.'],
            ],
            'samsung-galaxy-a54-5g' => [
                ['component_name' => 'Baterai', 'score' => 6.5, 'reason' => 'Menggunakan perekat cukup kuat tanpa pull-tab, namun penutup belakang mudah dilepas.'],
                ['component_name' => 'Port USB-C', 'score' => 8.5, 'reason' => 'Berada di sub-board terpisah sehingga bisa diganti cepat tanpa solder.'],
                ['component_name' => 'Layar AMOLED', 'score' => 6.0, 'reason' => 'Perlu melepas penutup belakang dan baterai sebelum mengangkat layar.'],
            ],
            'xiaomi-redmi-note-12' => [
                ['component_name' => 'Port USB-C', 'score' => 9.0, 'reason' => 'Board pengisian terpisah dan memakai baut Phillips standar.'],
                ['component_name' => 'Baterai', 'score' => 8.0, 'reason' => 'Dilengkapi plastik penarik baterai sehingga aman dilepas.'],
                ['component_name' => 'Layar', 'score' => 6.5, 'reason' => 'Fleksibel layar mudah diakses dari bagian belakang.'],
            ],
            'realme-3' => [
                ['component_name' => 'Penutup Belakang', 'score' => 9.0, 'reason' => 'Menggunakan klip plastik tanpa lem permanen.'],
                ['component_name' => 'Baterai', 'score' => 8.5, 'reason' => 'Memiliki strip penarik hijau yang mudah dilepas pemula.'],
                ['component_name' => 'Port Micro-USB', 'score' => 8.0, 'reason' => 'Terletak pada papan bawah modular.'],
            ],
            'ipad-air-5' => [
                ['component_name' => 'Layar', 'score' => 4.0, 'reason' => 'Layar menyatu dengan kaca (laminated) dan memakai perekat sangat kuat.'],
                ['component_name' => 'Baterai', 'score' => 3.5, 'reason' => 'Terlem kuat ke bodi belakang dan berada di bawah layar yang rapuh.'],
                ['component_name' => 'Port USB-C', 'score' => 6.5, 'reason' => 'Konektor modular, namun akses tetap harus melewati pembongkaran layar.'],
            ],
            'samsung-galaxy-tab-s9-fe' => [
                ['component_name' => 'Layar', 'score' => 5.0, 'reason' => 'Membutuhkan pemanasan merata untuk membuka lem IP68 tanpa meretakkan panel.'],
                ['component_name' => 'Baterai', 'score' => 6.0, 'reason' => 'Konektor mudah dilepas setelah layar terbuka.'],
            ],
            'xiaomi-pad-6' => [
                ['component_name' => 'Layar', 'score' => 5.5, 'reason' => 'Perekat bingkai cukup rapat, disarankan memakai opening pick secara perlahan.'],
                ['component_name' => 'Baterai', 'score' => 6.5, 'reason' => 'Kapasitas besar dengan jalur fleksibel yang rapi.'],
            ],
            'asus-vivobook-14-a1404' => [
                ['component_name' => 'Kipas & Pasta Termal', 'score' => 9.0, 'reason' => 'Penutup bawah mudah dibuka dengan obeng Phillips standar.'],
                ['component_name' => 'SSD NVMe', 'score' => 9.5, 'reason' => 'Slot M.2 dapat langsung dilepas dan ditingkatkan.'],
                ['component_name' => 'Baterai', 'score' => 8.5, 'reason' => 'Tidak dilem, cukup buka beberapa baut penahan dan cabut soket.'],
            ],
            'lenovo-thinkpad-x1-carbon-gen-10' => [
                ['component_name' => 'Kipas & Pendingin', 'score' => 9.0, 'reason' => 'Baut captive pada penutup bawah memudahkan perawatan rutin.'],
                ['component_name' => 'Baterai & SSD', 'score' => 9.0, 'reason' => 'Komponen modular dan mudah diganti dalam 15 menit.'],
                ['component_name' => 'RAM', 'score' => 2.0, 'reason' => 'RAM disolder langsung ke motherboard dan tidak dapat di-upgrade.'],
            ],
            'macbook-air-m1-a2337' => [
                ['component_name' => 'Baterai', 'score' => 7.5, 'reason' => 'Memakai strip perekat tarik meski perlu obeng Pentalobe P5 khusus.'],
                ['component_name' => 'Port USB-C', 'score' => 8.5, 'reason' => 'Papan port Thunderbolt modular dan mudah diganti.'],
                ['component_name' => 'SSD & RAM', 'score' => 1.0, 'reason' => 'Terintegrasi dengan chip M1 pada logic board.'],
            ],
            'msi-mag-infinite-s3' => [
                ['component_name' => 'RAM & SSD', 'score' => 9.5, 'reason' => 'Panel samping standar desktop, semua slot mudah dijangkau.'],
                ['component_name' => 'Pendingin CPU & Pasta Termal', 'score' => 9.0, 'reason' => 'Dudukan heatsink standar dan ruang kerja cukup lega.'],
            ],
            'sony-playstation-5' => [
                ['component_name' => 'Pembersihan Debu & Kipas', 'score' => 8.5, 'reason' => 'Penutup samping bisa dilepas tanpa alat dan tersedia lubang vakum debu khusus.'],
                ['component_name' => 'Slot SSD M.2', 'score' => 9.5, 'reason' => 'Cukup lepas satu baut penutup slot ekspansi.'],
                ['component_name' => 'Motherboard & Liquid Metal', 'score' => 3.5, 'reason' => 'Pembongkaran penuh butuh banyak sekrup dan kehati-hatian pada liquid metal.'],
            ],
            'nintendo-switch-oled' => [
                ['component_name' => 'Analog Joy-Con', 'score' => 8.0, 'reason' => 'Modul analog terpasang dengan baut tanpa solder.'],
                ['component_name' => 'Baterai', 'score' => 7.0, 'reason' => 'Akses dari penutup belakang, namun perekat baterai agak kuat.'],
            ],
            'iphone-15' => [
                ['component_name' => 'Kaca Belakang', 'score' => 8.5, 'reason' => 'Arsitektur dual-entry memungkinkan penggantian kaca belakang terpisah tanpa membuka layar depan.'],
                ['component_name' => 'Baterai', 'score' => 7.5, 'reason' => 'Mudah diakses dari sisi belakang menggunakan strip perekat tarik.'],
            ],
            'samsung-galaxy-s24-ultra' => [
                ['component_name' => 'Baterai', 'score' => 8.5, 'reason' => 'Dilengkapi kantong penarik (pull-pouch) sehingga pelepasan aman tanpa pelarut berlebih.'],
                ['component_name' => 'Port USB-C', 'score' => 8.5, 'reason' => 'Berada di daughterboard bawah modular dengan baut Phillips standar.'],
            ],
            'acer-nitro-5-an515-58' => [
                ['component_name' => 'RAM & SSD', 'score' => 9.5, 'reason' => 'Dua slot RAM SO-DIMM, dua slot M.2 NVMe, dan satu bay SATA 2,5 inci mudah diakses dari 11 baut bawah.'],
                ['component_name' => 'Kipas Ganda & Pasta Termal', 'score' => 8.5, 'reason' => 'Penutup bawah mudah dibuka dan modul pendingin tersusun terbuka.'],
            ],
            'lenovo-thinkpad-t14-gen-4' => [
                ['component_name' => 'Baterai & SSD', 'score' => 9.0, 'reason' => 'Penutup bawah memakai captive screws dan seluruh komponen utama modular.'],
                ['component_name' => 'Keyboard', 'score' => 8.5, 'reason' => 'Dapat dilepas langsung dari bagian atas setelah membuka dua baut penahan.'],
            ],
            'macbook-pro-14-m3-pro' => [
                ['component_name' => 'Baterai', 'score' => 7.5, 'reason' => 'Baterai menggunakan strip perekat tarik di seluruh selnya.'],
                ['component_name' => 'Port Samping', 'score' => 8.5, 'reason' => 'Port MagSafe, Thunderbolt, dan audio bersifat modular.'],
            ],
            'xbox-series-x' => [
                ['component_name' => 'Kipas & Heatsink', 'score' => 9.0, 'reason' => 'Dua sekrup belakang langsung membuka ruang kipas utama 130mm untuk pembersihan rutin.'],
                ['component_name' => 'PSU Internal', 'score' => 8.5, 'reason' => 'Tersambung tanpa kabel rumit sehingga dapat diangkat sebagai modul utuh.'],
            ],
            'steam-deck-oled' => [
                ['component_name' => 'SSD & Analog Stick', 'score' => 9.5, 'reason' => 'Sekrup Torx T6 langsung ke ulir logam; SSD M.2 2230, kipas, dan analog modular tanpa solder.'],
                ['component_name' => 'Layar OLED', 'score' => 7.5, 'reason' => 'Dapat diganti setelah melepas penutup belakang dan perekat tepi layar.'],
            ],
        ];

        foreach ($scoresBySlug as $slug => $items) {
            $device = Device::where('slug', $slug)->first();
            if (! $device) {
                continue;
            }

            foreach ($items as $item) {
                RepairabilityScore::updateOrCreate(
                    [
                        'device_id' => $device->id,
                        'component_name' => $item['component_name'],
                    ],
                    [
                        'score' => $item['score'],
                        'reason' => $item['reason'],
                    ]
                );
            }
        }
    }
}
