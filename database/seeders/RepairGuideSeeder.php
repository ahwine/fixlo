<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Part;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;

class RepairGuideSeeder extends Seeder
{
    public function run(): void
    {
        $devices = Device::pluck('id', 'slug');
        $problems = Problem::pluck('id', 'slug');
        $tools = Tool::pluck('id', 'slug');
        $parts = Part::pluck('id', 'slug');
        $adminId = User::where('email', 'admin@fixlo.test')->value('id');
        $demoUserId = User::where('email', 'user@fixlo.test')->value('id');

        $guides = [
            [
                'slug' => 'ganti-baterai-iphone-13',
                'device_id' => $devices['iphone-13'] ?? null,
                'problem_id' => $problems['hp-baterai-cepat-habis'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Cara Mengganti Baterai iPhone 13 dengan Aman',
                'summary' => 'Panduan lengkap melepas layar, memutuskan konektor baterai, menarik strip perekat, dan memasang baterai baru pada iPhone 13.',
                'difficulty' => 'moderate',
                'estimated_minutes' => 60,
                'risk_level' => 'medium',
                'prerequisites' => 'Kosongkan daya baterai hingga di bawah 25% sebelum membongkar dan cadangkan seluruh data penting.',
                'warnings' => 'Jangan mencongkel baterai memakai benda logam tajam atau menekuk sel baterai karena berisiko memicu percikan api.',
                'status' => 'published',
                'tool_slugs' => ['obeng-pentalobe-p2', 'obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                'part_slugs' => ['baterai-pengganti-oem', 'perekat-seal-layar'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Matikan iPhone, lepas baut Pentalobe, dan buka layar dengan suction cup',
                        'content' => "Matikan perangkat sepenuhnya lalu lepas dua baut Pentalobe P2 berukuran 6,8 mm di sisi kanan dan kiri port Lightning.\nPanaskan tepi bawah layar sekitar 60 detik memakai pengering rambut untuk melunakkan lem tahan air.\nTempelkan suction cup di tepi bawah layar dan tarik perlahan sambil menyelipkan opening pick plastik mengelilingi bingkai.",
                        'image' => 'images/guides/phone-suction-screen.jpg',
                        'gallery_images' => [
                            'images/guides/phone-suction-screen.jpg',
                            'images/guides/phone-disconnect-battery.jpg',
                        ],
                        'warning' => 'Jangan memasukkan opening pick lebih dari 3 mm agar tidak merusak kabel fleksibel Face ID di sisi atas.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Lepas pelat pelindung dan putuskan konektor baterai',
                        'content' => "Buka layar ke arah kiri seperti membuka buku dengan sudut maksimal 90 derajat.\nLepaskan baut pelat pelindung konektor baterai memakai obeng Phillips #000.\nCongkel soket konektor baterai secara vertikal ke atas menggunakan ujung spudger plastik agar seluruh daya terputus aman.",
                        'image' => 'images/guides/phone-disconnect-battery.jpg',
                        'gallery_images' => [
                            'images/guides/phone-disconnect-battery.jpg',
                            'images/guides/phone-adhesive-strips.jpg',
                        ],
                        'warning' => 'Selalu gunakan spudger plastik atau nilon non-konduktif saat melepas soket baterai.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Tarik strip perekat putih dari bawah sel baterai',
                        'content' => "Jepit ujung strip perekat putih pada tepi baterai memakai pinset ESD.\nTarik perlahan sejajar dengan permukaan bodi (sudut rendah sekitar 20 derajat) agar karet perekat memanjang dan lepas tanpa putus.\nUlangi untuk seluruh strip perekat hingga baterai dapat diangkat ringan tanpa paksaan.",
                        'image' => 'images/guides/phone-adhesive-strips.jpg',
                        'gallery_images' => [
                            'images/guides/phone-adhesive-strips.jpg',
                            'images/guides/phone-install-battery.jpg',
                        ],
                        'warning' => 'Jika strip perekat putus, teteskan sedikit isopropil alkohol 99% di pinggir baterai dan tunggu 2 menit sebelum mengangkat memakai kartu plastik.',
                    ],
                    [
                        'step_number' => 4,
                        'title' => 'Pasang baterai baru, hubungkan konektor, dan uji nyala',
                        'content' => "Bersihkan sisa perekat lama di rongga baterai lalu pasang strip perekat baru pada bagian belakang baterai pengganti.\nPosisikan baterai baru secara presisi hingga sejajar dengan soket logic board.\nSambungkan kembali konektor layar terlebih dahulu baru konektor baterai, uji nyala perangkat, kemudian pasang ulang seal tahan air dan tutup rapat.",
                        'image' => 'images/guides/phone-install-battery.jpg',
                        'gallery_images' => [
                            'images/guides/phone-install-battery.jpg',
                            'images/guides/phone-disconnect-battery.jpg',
                        ],
                        'warning' => 'Pasang ulang seal perekat bingkai jika ingin mempertahankan ketahanan cipratan air.',
                    ],
                ],
            ],
            [
                'slug' => 'ganti-baterai-samsung-galaxy-s24-ultra',
                'device_id' => $devices['samsung-galaxy-s24-ultra'] ?? null,
                'problem_id' => $problems['hp-baterai-cepat-habis'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Penggantian Baterai Samsung Galaxy S24 Ultra (Pull-Pouch)',
                'summary' => 'Panduan membuka panel kaca belakang Galaxy S24 Ultra, melepas koil NFC, dan mengganti baterai memakai kantong tarik bawaan.',
                'difficulty' => 'moderate',
                'estimated_minutes' => 50,
                'risk_level' => 'medium',
                'prerequisites' => 'Keluarkan S Pen dan baki kartu SIM, lalu turunkan daya baterai di bawah 25%.',
                'warnings' => 'Panaskan panel belakang secara merata agar lem IP68 lunak dan kaca tidak retak saat diangkat.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                'part_slugs' => ['baterai-pengganti-oem', 'perekat-seal-layar'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Panaskan dan angkat panel kaca belakang',
                        'content' => "Panaskan tepi kaca belakang selama 90 detik dengan suhu hangat merata.\nGunakan suction cup untuk membuka celah tipis dan selipkan opening pick plastik memutar di sekeliling bingkai.",
                        'image' => 'images/guides/phone-suction-screen.jpg',
                        'gallery_images' => ['images/guides/phone-suction-screen.jpg'],
                        'warning' => 'Hindari mencongkel dekat cincin kamera belakang agar lem tidak merusak lensa.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Lepas koil pengisian nirkabel dan cabut soket baterai',
                        'content' => "Lepaskan baut Phillips pada braket atas dan angkat modul pengisian nirkabel NFC secara perlahan.\nPutuskan soket baterai dari motherboard memakai spudger plastik sebelum menyentuh kabel lain.",
                        'image' => 'images/guides/phone-disconnect-battery.jpg',
                        'gallery_images' => ['images/guides/phone-disconnect-battery.jpg', 'images/guides/phone-install-battery.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Tarik kantong pull-pouch dan pasang baterai baru',
                        'content' => "Pegang kedua sisi plastik pull-pouch baterai lalu tarik tegak lurus ke atas secara perlahan.\nPasang baterai baru ke rongga sasis, sambungkan konektor, dan rekatkan ulang kaca belakang dengan lem baru.",
                        'image' => 'images/guides/phone-install-battery.jpg',
                        'gallery_images' => ['images/guides/phone-install-battery.jpg', 'images/guides/phone-adhesive-strips.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'perbaikan-port-usb-c-redmi-note-12',
                'device_id' => $devices['xiaomi-redmi-note-12'] ?? null,
                'problem_id' => $problems['hp-tidak-bisa-dicas'] ?? null,
                'user_id' => $demoUserId,
                'is_community' => true,
                'title' => 'Pembersihan & Penggantian Sub-Board Port USB-C Redmi Note 12',
                'summary' => 'Langkah sistematis membersihkan kotoran pada konektor USB-C atau mengganti papan pengisian daya (daughterboard) jika pin rusak.',
                'difficulty' => 'easy',
                'estimated_minutes' => 40,
                'risk_level' => 'low',
                'prerequisites' => 'Keluarkan baki kartu SIM sebelum membuka penutup belakang.',
                'warnings' => 'Jangan menyemprotkan cairan berlebih ke lubang mikrofon di sebelah port USB-C.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'heat-gun-hair-dryer', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd', 'kuas-halus-blower'],
                'part_slugs' => ['modul-port-usb-c', 'perekat-seal-layar'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Bersihkan debu padat dan buka penutup belakang',
                        'content' => "Matikan HP lalu bersihkan gumpalan debu kain di dalam lubang USB-C memakai pinset non-logam dan kuas halus.\nJika port tetap longgar, panaskan tepi penutup belakang dan buka dengan opening pick plastik.",
                        'image' => 'images/guides/phone-suction-screen.jpg',
                        'gallery_images' => ['images/guides/phone-suction-screen.jpg'],
                        'warning' => 'Hindari menusuk pin tengah konektor USB-C dengan jarum logam.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Putuskan soket baterai dan buka modul speaker bawah',
                        'content' => "Lepas baut Phillips penutup papan atas dan putuskan konektor baterai memakai spudger plastik.\nBuka seluruh baut pada modul speaker bagian bawah lalu angkat penutup plastiknya.",
                        'image' => 'images/guides/phone-disconnect-battery.jpg',
                        'gallery_images' => ['images/guides/phone-disconnect-battery.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Ganti sub-board USB-C dan rakit kembali',
                        'content' => "Lepaskan kabel fleksibel penghubung serta kabel antena koaksial di papan bawah.\nPasang modul sub-board USB-C pengganti, hubungkan kembali semua soket termasuk baterai, dan uji pengisian daya.",
                        'image' => 'images/guides/phone-install-battery.jpg',
                        'gallery_images' => ['images/guides/phone-install-battery.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'ganti-baterai-realme-3',
                'device_id' => $devices['realme-3'] ?? null,
                'problem_id' => $problems['hp-baterai-cepat-habis'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Mengganti Baterai Realme 3 (RMX1825) untuk Pemula',
                'summary' => 'Panduan ramah pemula mengganti baterai Realme 3 yang sudah drop tanpa perlu memanaskan layar depan.',
                'difficulty' => 'easy',
                'estimated_minutes' => 35,
                'risk_level' => 'low',
                'prerequisites' => 'Lepaskan slot kartu SIM dan pastikan daya baterai di bawah 25%.',
                'warnings' => 'Berhati-hatilah saat membuka casing belakang agar kabel fleksibel sensor sidik jari tidak tertarik.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik'],
                'part_slugs' => ['baterai-pengganti-oem'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Lepas baki SIM dan buka klip penutup belakang',
                        'content' => "Matikan perangkat dan keluarkan baki SIM.\nSelipkan opening pick dari celah bekas baki SIM untuk melepas klip penutup belakang polikarbonat secara memutar.",
                        'image' => 'images/guides/phone-suction-screen.jpg',
                        'gallery_images' => ['images/guides/phone-suction-screen.jpg'],
                        'warning' => 'Buka penutup belakang secara perlahan karena kabel sidik jari masih menempel ke mesin.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Buka pelindung motherboard dan cabut konektor baterai',
                        'content' => "Lepas baut Phillips pada pelindung plastik bagian atas.\nLepaskan fleksibel sidik jari lalu congkel konektor baterai memakai spudger plastik.",
                        'image' => 'images/guides/phone-disconnect-battery.jpg',
                        'gallery_images' => ['images/guides/phone-disconnect-battery.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Tarik tab perekat baterai dan pasang baterai baru',
                        'content' => "Tarik plastik penarik di samping baterai ke arah atas secara perlahan hingga baterai terlepas.\nPasang baterai baru, hubungkan konektor, lalu rapatkan kembali baut dan casing.",
                        'image' => 'images/guides/phone-adhesive-strips.jpg',
                        'gallery_images' => ['images/guides/phone-adhesive-strips.jpg', 'images/guides/phone-install-battery.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'ganti-layar-ipad-air-5',
                'device_id' => $devices['ipad-air-5'] ?? null,
                'problem_id' => $problems['tablet-layar-berkedip-ghost-touch'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Prosedur Penggantian Modul Layar iPad Air Generasi 5',
                'summary' => 'Panduan teknis melepas layar laminasi iPad Air 5 yang retak atau mengalami ghost touch dengan tetap menjaga sensor Touch ID.',
                'difficulty' => 'advanced',
                'estimated_minutes' => 90,
                'risk_level' => 'high',
                'prerequisites' => 'Siapkan meja kerja bersih dan luas, serta tempatkan baut berdasarkan posisinya.',
                'warnings' => 'Kabel fleksibel Touch ID terikat pada tombol daya; jika putus, fitur sidik jari tidak akan berfungsi lagi.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                'part_slugs' => ['modul-layar-pengganti', 'perekat-seal-layar'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Lunakkan perekat dan potong lem di keempat sisi bezel layar',
                        'content' => "Panaskan tepian bezel tablet secara merata pada suhu sedang (sekitar 60 sampai 70 derajat Celcius) agar lem melunak tanpa menguningkan diffuser LCD.\nAngkat sedikit sudut layar memakai suction cup dan selipkan opening pick plastik mengelilingi bingkai tidak lebih dari 4 mm.",
                        'image' => 'images/guides/tablet-opening-pick.jpg',
                        'gallery_images' => ['images/guides/tablet-opening-pick.jpg', 'images/guides/phone-suction-screen.jpg'],
                        'warning' => 'Berhenti di sisi kabel fleksibel kanan bawah dan dekat kamera depan.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Putuskan konektor baterai sebelum melepas fleksibel layar',
                        'content' => "Buka layar perlahan seperti buku dan lepas braket logam pelindung konektor memakai obeng Phillips #000.\nPutuskan terlebih dahulu jalur daya baterai menggunakan spudger plastik sebelum melepas dua soket kabel layar.",
                        'image' => 'images/guides/phone-disconnect-battery.jpg',
                        'gallery_images' => ['images/guides/phone-disconnect-battery.jpg'],
                        'warning' => 'Jangan menyentuh pin konektor layar dengan benda logam saat baterai masih terhubung.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Uji layar pengganti dan pasang perekat bingkai baru',
                        'content' => "Pasang kabel layar pengganti sementara lalu nyalakan tablet untuk menguji warna tampilan dan respons sentuhan di semua sudut.\nMatikan kembali, bersihkan sisa lem lama pada rangka aluminium, pasang perekat bingkai baru, dan rapatkan layar.",
                        'image' => 'images/guides/tablet-opening-pick.jpg',
                        'gallery_images' => ['images/guides/tablet-opening-pick.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'bersihkan-kipas-ganti-pasta-termal-vivobook-14',
                'device_id' => $devices['asus-vivobook-14-a1404'] ?? null,
                'problem_id' => $problems['laptop-overheating-kipas-berisik'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Membersihkan Kipas dan Mengganti Pasta Termal ASUS VivoBook 14',
                'summary' => 'Solusi utama mengatasi laptop panas berlebih, kipas berisik, dan performa turun dengan membersihkan debu heatsink serta mengaplikasikan pasta termal baru.',
                'difficulty' => 'easy',
                'estimated_minutes' => 45,
                'risk_level' => 'low',
                'prerequisites' => 'Matikan laptop (Shut Down, bukan Sleep) dan cabut adaptor serta semua perangkat USB.',
                'warnings' => 'Selalu cabut soket kabel baterai dari motherboard sebelum melepas baut heatsink logam.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                'part_slugs' => ['pasta-termal-non-konduktif'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Buka seluruh baut penutup bawah laptop',
                        'content' => "Balikkan laptop di atas alas lembut anti-statis.\nLepas semua baut Phillips di penutup bawah dan kelompokkan posisinya karena baut di sisi engsel berukuran lebih panjang.\nGunakan opening pick plastik untuk melepas klip penutup bawah secara perlahan.",
                        'image' => 'images/guides/laptop-bottom-cover.jpg',
                        'gallery_images' => ['images/guides/laptop-bottom-cover.jpg', 'images/guides/laptop-fan-cleaning.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Cabut konektor baterai terlebih dahulu',
                        'content' => "Geser pengunci logam atau tarik perlahan soket kabel baterai menjauhi motherboard menggunakan spudger plastik.\nTekan tombol daya selama 5 detik setelah baterai dilepas untuk membuang sisa muatan kapasitor.",
                        'image' => 'images/guides/macbook-battery-disconnect.jpg',
                        'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                        'warning' => 'Jangan memakai obeng logam saat memutus soket baterai.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Bersihkan debu pada bilah kipas dan kisi ventilasi',
                        'content' => "Lepas kabel kipas dan baut penahan kipas dari sasis.\nTahan bilah kipas dengan jari saat menyapu atau meniup debu yang menyumbat kisi heatsink agar bearing kipas tidak rusak.",
                        'image' => 'images/guides/laptop-fan-cleaning.jpg',
                        'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg', 'images/guides/laptop-thermal-paste.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 4,
                        'title' => 'Ganti pasta termal prosesor dan pasang ulang heatsink',
                        'content' => "Buka baut heatsink sesuai urutan angka mundur.\nBersihkan pasta lama yang mengering di permukaan chip silikon dan plat tembaga memakai isopropil alkohol 99% dan kain microfiber.\nOleskan pasta termal baru seukuran sebutir beras di tengah chip prosesor, lalu kencangkan baut secara menyilang.",
                        'image' => 'images/guides/laptop-thermal-paste.jpg',
                        'gallery_images' => ['images/guides/laptop-thermal-paste.jpg', 'images/guides/laptop-fan-cleaning.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'perawatan-termal-kipas-ganda-acer-nitro-5',
                'device_id' => $devices['acer-nitro-5-an515-58'] ?? null,
                'problem_id' => $problems['laptop-overheating-kipas-berisik'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Pembersihan Kipas Ganda & Repaste CPU/GPU Acer Nitro 5 (AN515-58)',
                'summary' => 'Prosedur perawatan pendingin kipas ganda pada seri Acer Nitro 5 untuk menurunkan suhu gaming hingga 10 derajat lebih dingin.',
                'difficulty' => 'moderate',
                'estimated_minutes' => 55,
                'risk_level' => 'medium',
                'prerequisites' => 'Matikan penuh laptop, cabut charger, dan siapkan wadah magnetik untuk memisahkan 11 baut penutup bawah.',
                'warnings' => 'Pastikan konektor baterai terputus total sebelum melepas pelat heatsink CPU dan GPU.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                'part_slugs' => ['pasta-termal-non-konduktif'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Lepas 11 baut Phillips dan buka casing bawah Acer Nitro 5',
                        'content' => "Lepaskan seluruh 11 baut pada penutup bawah memakai obeng Phillips.\nSelipkan opening pick mulai dari sudut ventilasi belakang untuk membuka klip penutup bawah secara merata.",
                        'image' => 'images/guides/laptop-bottom-cover.jpg',
                        'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Putuskan soket baterai dan bersihkan kedua kipas pendingin',
                        'content' => "Cabut soket baterai memakai spudger plastik.\nLepaskan debu tebal yang menumpuk di antara kipas CPU, kipas GPU, dan kisi pembuangan belakang menggunakan kuas halus anti-statis.",
                        'image' => 'images/guides/laptop-fan-cleaning.jpg',
                        'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg', 'images/guides/macbook-battery-disconnect.jpg'],
                        'warning' => 'Jangan meniup kipas hingga berputar kencang saat kabel kipas masih terhubung ke motherboard.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Aplikasikan pasta termal baru pada chip CPU dan GPU',
                        'content' => "Buka baut bernomor pada modul heatsink, angkat lurus ke atas, lalu bersihkan sisa pasta lama memakai alkohol 99%.\nTeteskan pasta termal non-konduktif baru di tengah die CPU dan GPU, pasang heatsink kembali dengan urutan angka 1 sampai 7, lalu hubungkan baterai.",
                        'image' => 'images/guides/laptop-thermal-paste.jpg',
                        'gallery_images' => ['images/guides/laptop-thermal-paste.jpg', 'images/guides/laptop-fan-cleaning.jpg'],
                        'warning' => 'Pertahankan atau ganti thermal putty pada chip VRM/VRAM jika sudah robek.',
                    ],
                ],
            ],
            [
                'slug' => 'ganti-baterai-macbook-air-m1',
                'device_id' => $devices['macbook-air-m1-a2337'] ?? null,
                'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => 'Cara Mengganti Baterai Internal MacBook Air M1 (A2337)',
                'summary' => 'Langkah membuka penutup bawah Pentalobe, memutus papan daya baterai, dan mengganti baterai internal MacBook Air M1.',
                'difficulty' => 'moderate',
                'estimated_minutes' => 60,
                'risk_level' => 'medium',
                'prerequisites' => 'Gunakan daya baterai hingga tersisa di bawah 25% dan siapkan obeng Pentalobe P5 serta Phillips #000.',
                'warnings' => 'Jangan meneteskan alkohol di sekitar kabel trackpad karena dapat merusak lapisan fleksibel.',
                'status' => 'published',
                'tool_slugs' => ['obeng-pentalobe-p5', 'obeng-phillips-000', 'spudger-plastik', 'pinset-esd', 'isopropil-alkohol-99'],
                'part_slugs' => ['baterai-laptop-internal'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Buka penutup bawah memakai obeng Pentalobe P5',
                        'content' => "Matikan MacBook Air sepenuhnya.\nLepas 10 baut Pentalobe pada casing bawah sambil menandai posisi baut panjang di dekat engsel.\nAngkat penutup aluminium dari sisi belakang hingga klip tengah terlepas.",
                        'image' => 'images/guides/laptop-bottom-cover.jpg',
                        'gallery_images' => ['images/guides/laptop-bottom-cover.jpg', 'images/guides/macbook-battery-disconnect.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Putuskan soket data dan sekrup daya baterai',
                        'content' => "Lepas stiker penutup soket baterai dan angkat konektor papan data baterai ke atas dengan spudger plastik.\nBuka sekrup pengikat lidah konektor daya baterai agar aliran listrik dari sel baterai terputus total.",
                        'image' => 'images/guides/macbook-battery-disconnect.jpg',
                        'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                        'warning' => 'Jangan gunakan pinset logam di sekitar konektor baterai utama.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Lepas strip perekat dan pasang baterai baru',
                        'content' => "Tarik strip perekat di bawah sel baterai dengan pinset secara perlahan hingga semua sel terlepas.\nBersihkan sisa lem, pasang baterai pengganti, sambungkan ulang soket daya dan data, lalu tutup casing.",
                        'image' => 'images/guides/phone-adhesive-strips.jpg',
                        'gallery_images' => ['images/guides/phone-adhesive-strips.jpg', 'images/guides/macbook-battery-disconnect.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'ganti-pasta-termal-pc-desktop-msi',
                'device_id' => $devices['msi-mag-infinite-s3'] ?? null,
                'problem_id' => $problems['pc-panas-atau-no-display'] ?? null,
                'user_id' => $demoUserId,
                'is_community' => true,
                'title' => 'Perawatan Debu dan Penggantian Pasta Termal CPU Desktop PC',
                'summary' => 'Panduan komunitas membersihkan heatsink prosesor desktop PC dan mengganti pasta termal agar suhu tetap stabil di bawah beban berat.',
                'difficulty' => 'easy',
                'estimated_minutes' => 35,
                'risk_level' => 'low',
                'prerequisites' => 'Matikan PC, alihkan sakelar PSU ke posisi O, dan cabut kabel listrik dari stopkontak.',
                'warnings' => 'Sentuh bagian logam casing sebelum menyentuh motherboard untuk membuang listrik statis.',
                'status' => 'published',
                'tool_slugs' => ['obeng-phillips-000', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                'part_slugs' => ['pasta-termal-non-konduktif'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Buka panel samping casing dan lepas cooler CPU',
                        'content' => "Lepas dua sekrup belakang panel samping lalu geser panel keluar.\nCabut kabel CPU_FAN dari motherboard dan kendurkan baut dudukan cooler secara menyilang sebelum mengangkat heatsink lurus ke atas.",
                        'image' => 'images/guides/pc-cooler-mount.jpg',
                        'gallery_images' => ['images/guides/pc-cooler-mount.jpg', 'images/guides/laptop-fan-cleaning.jpg'],
                        'warning' => 'Putar heatsink sedikit ke kiri-kanan sebelum mengangkat agar prosesor tidak ikut tertarik keluar dari soket.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Bersihkan debu sirip pendingin dan permukaan IHS CPU',
                        'content' => "Bersihkan debu pada filter udara, kipas casing, dan sirip pendingin dengan kuas halus.\nLap sisa pasta termal lama pada permukaan IHS prosesor memakai isopropil alkohol 99% dan kain microfiber hingga mengilap bersih.",
                        'image' => 'images/guides/laptop-fan-cleaning.jpg',
                        'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg', 'images/guides/pc-cooler-mount.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Oleskan pasta termal baru dan pasang ulang cooler',
                        'content' => "Teteskan pasta termal non-konduktif seukuran kacang polong kecil di tengah prosesor.\nPasang kembali cooler dengan tekanan merata secara menyilang dan colokkan kembali kabel CPU_FAN ke header motherboard.",
                        'image' => 'images/guides/laptop-thermal-paste.jpg',
                        'gallery_images' => ['images/guides/laptop-thermal-paste.jpg', 'images/guides/pc-cooler-mount.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => 'bersihkan-debu-kipas-playstation-5',
                'device_id' => $devices['sony-playstation-5'] ?? null,
                'problem_id' => $problems['console-overheat-atau-drift'] ?? null,
                'user_id' => $demoUserId,
                'is_community' => true,
                'title' => 'Membersihkan Penumpukan Debu dan Kipas PlayStation 5 Tanpa Membatalkan Garansi',
                'summary' => 'Langkah aman membuka pelat samping PS5 untuk membersihkan lubang penangkap debu dan bilah kipas guna mencegah overheat.',
                'difficulty' => 'easy',
                'estimated_minutes' => 30,
                'risk_level' => 'low',
                'prerequisites' => 'Matikan penuh PS5 (bukan Rest Mode), cabut semua kabel, dan tunggu 15 menit hingga mesin dingin.',
                'warnings' => 'Jangan melepas segel garansi jika konsol masih dalam masa garansi resmi Sony Indonesia.',
                'status' => 'published',
                'tool_slugs' => ['kuas-halus-blower', 'obeng-phillips-000'],
                'part_slugs' => [],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Lepas dudukan dan angkat pelat samping PS5',
                        'content' => "Letakkan PS5 mendatar di atas alas lembut anti-statis.\nAngkat sedikit sudut belakang pelat samping lalu geser perlahan ke arah bawah hingga seluruh pengait terlepas.",
                        'image' => 'images/guides/console-plate-removal.jpg',
                        'gallery_images' => ['images/guides/console-plate-removal.jpg', 'images/guides/console-fan-dust.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Bersihkan lubang dust catcher dan kisi kipas 120 mm',
                        'content' => "Gunakan kuas halus atau penyedot debu berdaya rendah pada dua lubang penangkap debu segitiga.\nJika diperlukan pembersihan lebih dalam, buka baut penutup kipas dengan obeng Torx T8 Security, bersihkan bilah kipas tanpa mencabut segel garansi utama, lalu pasang pelat samping kembali hingga klik.",
                        'image' => 'images/guides/console-fan-dust.jpg',
                        'gallery_images' => ['images/guides/console-fan-dust.jpg', 'images/guides/console-plate-removal.jpg'],
                        'warning' => 'Jangan menjatuhkan sekrup kecil ke dalam rongga kipas konsol.',
                    ],
                ],
            ],
        ];

        foreach ($guides as $guideData) {
            $steps = $guideData['steps'];
            $toolSlugs = $guideData['tool_slugs'];
            $partSlugs = $guideData['part_slugs'];
            unset($guideData['steps'], $guideData['tool_slugs'], $guideData['part_slugs']);

            $guide = RepairGuide::updateOrCreate(['slug' => $guideData['slug']], $guideData);

            $guide->steps()->delete();
            foreach ($steps as $step) {
                $guide->steps()->create($step);
            }

            $toolSync = [];
            foreach ($toolSlugs as $tSlug) {
                if (isset($tools[$tSlug])) {
                    $toolSync[$tools[$tSlug]] = ['quantity' => 1, 'required' => true];
                }
            }
            $guide->tools()->sync($toolSync);

            $partSync = [];
            foreach ($partSlugs as $pSlug) {
                if (isset($parts[$pSlug])) {
                    $partSync[$parts[$pSlug]] = ['quantity' => 1, 'required' => true];
                }
            }
            $guide->parts()->sync($partSync);
        }
    }
}
