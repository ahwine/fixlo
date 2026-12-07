<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Device;
use App\Models\DeviceCategory;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = DeviceCategory::pluck('id', 'slug');
        $brands = Brand::pluck('id', 'slug');

        $devices = [
            [
                'device_category_id' => $categories['handphone'],
                'brand_id' => $brands['apple'],
                'name' => 'iPhone 13',
                'slug' => 'iphone-13',
                'model_number' => 'A2633',
                'release_year' => 2021,
                'description' => 'Smartphone layar OLED 6,1 inci dengan rangka aluminium. Pembukaan dimulai dari sisi layar menggunakan pemanas ringan dan obeng Pentalobe.',
                'specifications' => [
                    'Layar' => '6,1 inci Super Retina XDR OLED',
                    'Baterai' => '3.227 mAh Li-Ion',
                    'Port' => 'Lightning',
                    'Perekat Layar' => 'Lem tahan air (water-resistant seal)',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['handphone'],
                'brand_id' => $brands['samsung'],
                'name' => 'Samsung Galaxy A54 5G',
                'slug' => 'samsung-galaxy-a54-5g',
                'model_number' => 'SM-A546E',
                'release_year' => 2023,
                'description' => 'Smartphone kelas menengah dengan penutup belakang kaca. Baterai dan sub-board USB-C dapat diakses setelah melepas panel belakang.',
                'specifications' => [
                    'Layar' => '6,4 inci Super AMOLED 120Hz',
                    'Baterai' => '5.000 mAh',
                    'Port' => 'USB Type-C (board terpisah)',
                    'Baut' => 'Phillips #000 seragam',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['handphone'],
                'brand_id' => $brands['xiaomi'],
                'name' => 'Xiaomi Redmi Note 12',
                'slug' => 'xiaomi-redmi-note-12',
                'model_number' => '23021RAAEG',
                'release_year' => 2023,
                'description' => 'Smartphone populer dengan modul port pengisian terpisah (daughterboard) sehingga perbaikan konektor USB-C lebih terjangkau.',
                'specifications' => [
                    'Layar' => '6,67 inci AMOLED',
                    'Baterai' => '5.000 mAh',
                    'Port' => 'USB Type-C modular',
                    'Akses Dalam' => 'Dari penutup belakang',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['handphone'],
                'brand_id' => $brands['realme'],
                'name' => 'Realme 3',
                'slug' => 'realme-3',
                'model_number' => 'RMX1825',
                'release_year' => 2019,
                'description' => 'Smartphone dengan penutup belakang polikarbonat klip dan tab penarik baterai sehingga mudah dibuka untuk pemula.',
                'specifications' => [
                    'Layar' => '6,22 inci IPS LCD',
                    'Baterai' => '4.230 mAh (dengan pull-tab)',
                    'Port' => 'Micro-USB',
                    'Bodi' => 'Polikarbonat model klip',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['tablet'],
                'brand_id' => $brands['apple'],
                'name' => 'iPad Air Generasi 5',
                'slug' => 'ipad-air-5',
                'model_number' => 'A2588',
                'release_year' => 2022,
                'description' => 'Tablet 10,9 inci dengan layar laminasi penuh dan perekat layar yang cukup kuat. Membutuhkan kehati-hatian ekstra pada kabel fleksibel Touch ID.',
                'specifications' => [
                    'Layar' => '10,9 inci Liquid Retina (laminated)',
                    'Baterai' => '28,6 Wh Li-Polymer',
                    'Port' => 'USB Type-C',
                    'Catatan Servis' => 'Layar dan kaca menyatu',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['tablet'],
                'brand_id' => $brands['samsung'],
                'name' => 'Samsung Galaxy Tab S9 FE',
                'slug' => 'samsung-galaxy-tab-s9-fe',
                'model_number' => 'SM-X510',
                'release_year' => 2023,
                'description' => 'Tablet layar 10,9 inci dengan proteksi IP68. Pembukaan layar membutuhkan pemanasan merata di sekeliling bezel.',
                'specifications' => [
                    'Layar' => '10,9 inci TFT LCD 90Hz',
                    'Baterai' => '8.000 mAh',
                    'Port' => 'USB Type-C',
                    'Ketahanan' => 'Seal perekat IP68',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['tablet'],
                'brand_id' => $brands['xiaomi'],
                'name' => 'Xiaomi Pad 6',
                'slug' => 'xiaomi-pad-6',
                'model_number' => '23043RP34G',
                'release_year' => 2023,
                'description' => 'Tablet bodi aluminium unibody. Penggantian baterai dan layar diakses melalui sisi depan dengan opening pick.',
                'specifications' => [
                    'Layar' => '11 inci IPS LCD 144Hz',
                    'Baterai' => '8.840 mAh',
                    'Port' => 'USB Type-C 3.2',
                    'Material' => 'Aluminium unibody',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['laptop'],
                'brand_id' => $brands['asus'],
                'name' => 'ASUS VivoBook 14',
                'slug' => 'asus-vivobook-14-a1404',
                'model_number' => 'A1404ZA',
                'release_year' => 2023,
                'description' => 'Laptop ringkas 14 inci dengan penutup bawah berbahan plastik yang diamankan baut Phillips standar. Kipas, SSD NVMe, dan baterai mudah diakses.',
                'specifications' => [
                    'Layar' => '14 inci Full HD IPS',
                    'Penyimpanan' => 'M.2 NVMe SSD (dapat diganti)',
                    'Baterai' => '42 Wh 3-cell Li-Ion',
                    'Pendinginan' => '1 kipas + 1 heatpipe',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['laptop'],
                'brand_id' => $brands['lenovo'],
                'name' => 'Lenovo ThinkPad X1 Carbon Gen 10',
                'slug' => 'lenovo-thinkpad-x1-carbon-gen-10',
                'model_number' => '21CB',
                'release_year' => 2022,
                'description' => 'Laptop bisnis berbobot ringan dengan penutup bawah yang mudah dibuka (baut captive). Mendukung servis kipas ganda, SSD, dan baterai dengan cepat.',
                'specifications' => [
                    'Layar' => '14 inci IPS 16:10',
                    'RAM' => 'LPDDR5 (soldered)',
                    'Penyimpanan' => 'M.2 2280 NVMe SSD',
                    'Pendinginan' => 'Dual fan thermal assembly',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['mac'],
                'brand_id' => $brands['apple'],
                'name' => 'MacBook Air M1',
                'slug' => 'macbook-air-m1-a2337',
                'model_number' => 'A2337',
                'release_year' => 2020,
                'description' => 'MacBook tanpa kipas dengan penutup bawah baut Pentalobe. Baterai menggunakan strip perekat tarik sehingga cukup mudah diganti.',
                'specifications' => [
                    'Layar' => '13,3 inci Retina IPS',
                    'Baterai' => '49,9 Wh dengan adhesive pull-tabs',
                    'Pendinginan' => 'Pasif tanpa kipas',
                    'Port' => '2x Thunderbolt / USB-C modular',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['pc'],
                'brand_id' => $brands['msi'],
                'name' => 'MSI MAG Infinite S3 Desktop PC',
                'slug' => 'msi-mag-infinite-s3',
                'model_number' => 'MAG-S3-13',
                'release_year' => 2023,
                'description' => 'PC desktop kompak dengan panel samping yang mudah dilepas untuk pembersihan debu, ganti pasta termal prosesor, dan upgrade RAM/SSD.',
                'specifications' => [
                    'Form Factor' => 'Mid-Compact Desktop ATX/mATX',
                    'RAM' => '2x Slot DDR5 U-DIMM (upgradeable)',
                    'Penyimpanan' => 'M.2 NVMe + 2,5 inci SATA',
                    'Pendinginan' => 'Air cooler + kipas casing belakang',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['console'],
                'brand_id' => $brands['sony'],
                'name' => 'PlayStation 5 (Standard)',
                'slug' => 'sony-playstation-5',
                'model_number' => 'CFI-1218A',
                'release_year' => 2022,
                'description' => 'Konsol game dengan penutup samping snap-on tanpa baut untuk akses cepat ke lubang penyedot debu, kipas pendingin, dan slot ekspansi SSD M.2.',
                'specifications' => [
                    'Penyimpanan' => '825 GB SSD + Slot Ekspansi M.2 NVMe',
                    'Pendingin' => 'Kipas besar 120 mm + Liquid Metal',
                    'Akses Debu' => 'Penutup samping lepas-pasang tanpa alat',
                    'Baut Kipas' => 'Torx Security T8',
                ],
                'is_active' => true,
            ],
            [
                'device_category_id' => $categories['console'],
                'brand_id' => $brands['nintendo'],
                'name' => 'Nintendo Switch OLED',
                'slug' => 'nintendo-switch-oled',
                'model_number' => 'HEG-001',
                'release_year' => 2021,
                'description' => 'Konsol genggam layar OLED 7 inci. Analog Joy-Con, baterai, dan slot microSD bersifat modular sehingga mudah diganti.',
                'specifications' => [
                    'Layar' => '7 inci OLED',
                    'Baterai' => '4.310 mAh Li-Ion',
                    'Kontroler' => 'Joy-Con modular (sering perlu ganti analog)',
                    'Baut' => 'Tri-point Y00 & Phillips #000',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($devices as $device) {
            Device::updateOrCreate(['slug' => $device['slug']], $device);
        }
    }
}
