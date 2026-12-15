<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\GuideStep;
use App\Models\Part;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RepairGuideSeeder extends Seeder
{
    public function run(): void
    {
        $devicesBySlug = Device::pluck('id', 'slug');
        $problems = Problem::pluck('id', 'slug');
        $tools = Tool::pluck('id', 'slug');
        $parts = Part::pluck('id', 'slug');
        $adminId = User::where('email', 'admin@fixlo.test')->value('id');
        $demoUserId = User::where('email', 'user@fixlo.test')->value('id') ?? $adminId;

        // 1. Sepuluh panduan unggulan utama (slug dipertahankan untuk pengujian & alur diagnosa)
        $flagshipGuides = [
            [
                'slug' => 'ganti-baterai-iphone-13',
                'device_id' => $devicesBySlug['iphone-13'] ?? null,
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
                'device_id' => $devicesBySlug['samsung-galaxy-s24-ultra'] ?? null,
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
                'device_id' => $devicesBySlug['xiaomi-redmi-note-12'] ?? null,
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
                'device_id' => $devicesBySlug['realme-3'] ?? null,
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
                'device_id' => $devicesBySlug['ipad-air-5'] ?? null,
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
                'device_id' => $devicesBySlug['asus-vivobook-14-a1404'] ?? null,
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
                'device_id' => $devicesBySlug['acer-nitro-5-an515-58'] ?? null,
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
                'device_id' => $devicesBySlug['macbook-air-m1-a2337'] ?? null,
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
                'device_id' => $devicesBySlug['msi-mag-infinite-s3'] ?? null,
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
                'device_id' => $devicesBySlug['sony-playstation-5'] ?? null,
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

        $flagshipByDeviceId = [];
        $flagshipBaseTime = now();
        foreach ($flagshipGuides as $fIdx => $guideData) {
            if (! $guideData['device_id']) {
                continue;
            }
            $flagshipByDeviceId[$guideData['device_id']][] = $guideData['slug'];
            $steps = $guideData['steps'];
            $toolSlugs = $guideData['tool_slugs'];
            $partSlugs = $guideData['part_slugs'];
            unset($guideData['steps'], $guideData['tool_slugs'], $guideData['part_slugs']);

            $guide = RepairGuide::updateOrCreate(['slug' => $guideData['slug']], $guideData);
            $ts = $flagshipBaseTime->copy()->addSeconds($fIdx);
            $guide->forceFill(['created_at' => $ts, 'updated_at' => $ts])->saveQuietly();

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

        // 2. Pastikan SELURUH 146 model perangkat memiliki 2 panduan perbaikan teknis bergambar (Batch Upsert Cepat)
        // Gunakan waktu 5 menit lebih awal agar 10 panduan unggulan utama tampil paling atas pada daftar terbaru
        $batchTime = now()->subMinutes(5);
        $allDevices = Device::with(['category', 'brand'])->where('is_active', true)->get();

        $guideRows = [];
        $metaBySlug = [];

        foreach ($allDevices as $device) {
            $pair = $this->buildDeviceGuides($device, $problems, $adminId, $demoUserId);
            $hasFlagship = isset($flagshipByDeviceId[$device->id]);

            foreach ($pair as $idx => $g) {
                // Jika perangkat sudah punya 1 panduan flagship utama, tambahkan panduan kedua agar total 2 panduan per model
                if ($hasFlagship && $idx === 0) {
                    continue;
                }

                $slug = $g['slug'];
                $guideRows[] = [
                    'device_id' => $device->id,
                    'problem_id' => $g['problem_id'],
                    'user_id' => $g['user_id'],
                    'is_community' => $g['is_community'],
                    'title' => $g['title'],
                    'slug' => $slug,
                    'summary' => $g['summary'],
                    'difficulty' => $g['difficulty'],
                    'estimated_minutes' => $g['estimated_minutes'],
                    'risk_level' => $g['risk_level'],
                    'prerequisites' => $g['prerequisites'],
                    'warnings' => $g['warnings'],
                    'moderation_notes' => null,
                    'status' => 'published',
                    'created_at' => $batchTime,
                    'updated_at' => $batchTime,
                ];

                $metaBySlug[$slug] = [
                    'steps' => $g['steps'],
                    'tool_slugs' => $g['tool_slugs'],
                    'part_slugs' => $g['part_slugs'],
                ];
            }
        }

        if (empty($guideRows)) {
            return;
        }

        foreach (array_chunk($guideRows, 100) as $chunk) {
            RepairGuide::upsert(
                $chunk,
                ['slug'],
                ['device_id', 'problem_id', 'user_id', 'is_community', 'title', 'summary', 'difficulty', 'estimated_minutes', 'risk_level', 'prerequisites', 'warnings', 'status', 'updated_at']
            );
        }

        $generatedIdsBySlug = RepairGuide::whereIn('slug', array_keys($metaBySlug))->pluck('id', 'slug');
        $generatedIds = $generatedIdsBySlug->values()->all();

        GuideStep::whereIn('repair_guide_id', $generatedIds)->delete();
        DB::table('guide_tools')->whereIn('repair_guide_id', $generatedIds)->delete();
        DB::table('guide_parts')->whereIn('repair_guide_id', $generatedIds)->delete();

        $stepInserts = [];
        $toolInserts = [];
        $partInserts = [];

        foreach ($metaBySlug as $slug => $meta) {
            $gid = $generatedIdsBySlug[$slug] ?? null;
            if (! $gid) {
                continue;
            }

            foreach ($meta['steps'] as $step) {
                $stepInserts[] = [
                    'repair_guide_id' => $gid,
                    'step_number' => $step['step_number'],
                    'title' => $step['title'],
                    'content' => $step['content'],
                    'image' => $step['image'],
                    'gallery_images' => json_encode($step['gallery_images']),
                    'warning' => $step['warning'],
                    'created_at' => $batchTime,
                    'updated_at' => $batchTime,
                ];
            }

            foreach (array_unique($meta['tool_slugs']) as $tSlug) {
                if (isset($tools[$tSlug])) {
                    $toolInserts[] = [
                        'repair_guide_id' => $gid,
                        'tool_id' => $tools[$tSlug],
                        'quantity' => 1,
                        'required' => true,
                        'notes' => null,
                    ];
                }
            }

            foreach (array_unique($meta['part_slugs']) as $pSlug) {
                if (isset($parts[$pSlug])) {
                    $partInserts[] = [
                        'repair_guide_id' => $gid,
                        'part_id' => $parts[$pSlug],
                        'quantity' => 1,
                        'required' => true,
                        'notes' => null,
                    ];
                }
            }
        }

        foreach (array_chunk($stepInserts, 250) as $chunk) {
            GuideStep::insert($chunk);
        }
        foreach (array_chunk($toolInserts, 300) as $chunk) {
            DB::table('guide_tools')->insert($chunk);
        }
        foreach (array_chunk($partInserts, 300) as $chunk) {
            DB::table('guide_parts')->insert($chunk);
        }
    }

    private function buildDeviceGuides(Device $device, $problems, ?int $adminId, ?int $demoUserId): array
    {
        $cat = $device->category?->slug ?? 'handphone';
        $brand = $device->brand?->slug ?? '';
        $name = $device->name;
        $slug = $device->slug;
        $model = $device->model_number ? " ({$device->model_number})" : '';
        $specs = is_array($device->specifications) ? $device->specifications : [];
        $specBlob = strtolower(json_encode($specs) . ' ' . $name . ' ' . ($device->series ?? ''));

        // =========================================================
        // 1. HANDPHONE
        // =========================================================
        if ($cat === 'handphone') {
            if ($brand === 'apple') {
                $isBackModular = str_contains($slug, 'iphone-15') || str_contains($slug, 'iphone-16') || str_contains($slug, 'iphone-14') && ! str_contains($slug, '14-pro');
                $portLabel = (str_contains($slug, 'iphone-15') || str_contains($slug, 'iphone-16')) ? 'USB-C' : 'Lightning';
                $isTouchId = str_contains($slug, 'se');

                return [
                    [
                        'slug' => "penggantian-baterai-{$slug}",
                        'problem_id' => $problems['hp-baterai-cepat-habis'] ?? null,
                        'user_id' => $adminId,
                        'is_community' => false,
                        'title' => "Penggantian Baterai Internal {$name}{$model}",
                        'summary' => $isBackModular
                            ? "Prosedur melepas panel kaca belakang modular {$name}, memutus soket baterai dari logic board, dan memasang sel baterai baru."
                            : "Prosedur membuka layar {$name} menggunakan obeng Pentalobe P2, melepas strip perekat tarik, dan memasang baterai baru.",
                        'difficulty' => 'moderate',
                        'estimated_minutes' => 55,
                        'risk_level' => 'medium',
                        'prerequisites' => 'Kurangi daya baterai hingga di bawah 25% untuk menekan risiko termal dan cadangkan data perangkat.',
                        'warnings' => 'Jangan menekuk atau menusuk sel baterai Li-Ion dengan alat logam tajam selama proses pelepasan.',
                        'tool_slugs' => ['obeng-pentalobe-p2', 'obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                        'part_slugs' => ['baterai-pengganti-oem', 'perekat-seal-layar'],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => $isBackModular
                                    ? "Lepas baut Pentalobe P2 dan buka panel kaca belakang {$name}"
                                    : "Lepas dua baut Pentalobe P2 di sisi port {$portLabel} dan angkat layar",
                                'content' => $isBackModular
                                    ? "Matikan {$name} sepenuhnya lalu buka dua baut Pentalobe P2 di sebelah port {$portLabel}.\nPanaskan tepi kaca belakang selama 60 sampai 75 detik hingga perekat tahan air melunak, kemudian angkat memakai suction cup dan opening pick plastik."
                                    : "Matikan {$name} lalu lepaskan dua baut Pentalobe P2 di sisi port {$portLabel}.\nPanaskan tepi bawah layar sekitar 60 detik, tempelkan suction cup, dan selipkan opening pick plastik mengelilingi bingkai layar.",
                                'image' => 'images/guides/phone-suction-screen.jpg',
                                'gallery_images' => ['images/guides/phone-suction-screen.jpg', 'images/guides/phone-disconnect-battery.jpg'],
                                'warning' => 'Batasi kedalaman opening pick maksimal 3 mm agar kabel fleksibel internal tidak tergores.',
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Buka pelat pelindung konektor dan putuskan jalur daya baterai',
                                'content' => "Lepaskan baut penahan pelat pelindung konektor pada logic board dan susun baut sesuai ukurannya.\nGunakan ujung pipih spudger plastik untuk mengangkat soket baterai secara tegak lurus dari papan sirkuit.",
                                'image' => 'images/guides/phone-disconnect-battery.jpg',
                                'gallery_images' => ['images/guides/phone-disconnect-battery.jpg', 'images/guides/phone-adhesive-strips.jpg'],
                                'warning' => 'Pastikan konektor baterai menjadi soket pertama yang dilepas dan soket terakhir yang dipasang kembali.',
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Lepaskan perekat baterai lama dan pasang sel baterai baru',
                                'content' => "Tarik ujung strip perekat di bawah baterai menggunakan pinset ESD dengan sudut rendah dan tarikan stabil hingga seluruh lem terlepas.\nPasang baterai baru beserta perekatnya, hubungkan kembali soket, uji nyala {$name}, lalu rapatkan seal bingkai baru.",
                                'image' => 'images/guides/phone-install-battery.jpg',
                                'gallery_images' => ['images/guides/phone-install-battery.jpg', 'images/guides/phone-adhesive-strips.jpg'],
                                'warning' => 'Bersihkan sisa perekat lama dengan isopropil alkohol 99% agar permukaan baterai baru duduk rata.',
                            ],
                        ],
                    ],
                    [
                        'slug' => "penggantian-modul-layar-{$slug}",
                        'problem_id' => $problems['hp-layar-bermasalah'] ?? null,
                        'user_id' => $adminId,
                        'is_community' => false,
                        'title' => "Penggantian Modul Layar & Digitizer {$name}{$model}",
                        'summary' => "Langkah teknis mengganti panel layar {$name} yang retak, bergaris, atau kehilangan respons sentuh sambil menjaga modul sensor depan.",
                        'difficulty' => 'moderate',
                        'estimated_minutes' => 65,
                        'risk_level' => 'high',
                        'prerequisites' => 'Matikan perangkat, lepaskan kartu SIM fisik jika ada, dan siapkan perekat seal layar pengganti.',
                        'warnings' => $isTouchId
                            ? 'Pindahkan modul tombol Home Touch ID asli ke layar baru karena sensor dipasangkan langsung ke logic board.'
                            : 'Pindahkan modul sensor kedekatan dan earpiece atas dengan sangat hati-hati agar fungsi Face ID tetap berjalan.',
                        'tool_slugs' => ['obeng-pentalobe-p2', 'obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                        'part_slugs' => ['modul-layar-pengganti', 'perekat-seal-layar'],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Panaskan bezel depan dan buka panel layar {$name}",
                                'content' => "Lepaskan dua baut Pentalobe P2 di tepi bawah {$name}.\nHangatkan sekeliling bezel layar secara merata, tarik perlahan memakai suction cup, lalu iris perekat bingkai dengan opening pick plastik.",
                                'image' => 'images/guides/phone-disconnect-battery.jpg',
                                'gallery_images' => ['images/guides/phone-disconnect-battery.jpg', 'images/guides/phone-suction-screen.jpg'],
                                'warning' => 'Jangan membuka lipatan layar melebihi 90 derajat sebelum seluruh kabel fleksibel dilepas.',
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Putuskan soket baterai serta kabel fleksibel layar dan sensor',
                                'content' => "Buka braket pelindung konektor, cabut soket baterai terlebih dahulu dengan spudger plastik, kemudian lepaskan konektor tampilan dan digitizer.\nPindahkan modul sensor atas dari panel layar lama ke unit layar pengganti.",
                                'image' => 'images/guides/phone-disconnect-battery.jpg',
                                'gallery_images' => ['images/guides/phone-disconnect-battery.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Uji fungsi sentuh layar baru dan pasang seal tahan air',
                                'content' => "Hubungkan kabel layar baru dan soket baterai untuk menguji kecerahan, sensitivitas sentuh seluruh area, serta sensor depan sebelum direkatkan.\nMatikan kembali perangkat, tempelkan seal perekat bingkai baru, dan kunci kedua baut Pentalobe P2.",
                                'image' => 'images/guides/phone-install-battery.jpg',
                                'gallery_images' => ['images/guides/phone-install-battery.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                ];
            }

            // Android Handphone (Samsung, Xiaomi/Redmi/POCO, Realme)
            $isClipBack = str_contains($specBlob, 'polikarbonat') || str_contains($specBlob, 'klip');
            $isFoldable = str_contains($specBlob, 'foldable') || str_contains($slug, 'flip') || str_contains($slug, 'fold');

            return [
                [
                    'slug' => "penggantian-baterai-{$slug}",
                    'problem_id' => $problems['hp-baterai-cepat-habis'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Penggantian Baterai Internal {$name}{$model}",
                    'summary' => "Panduan melepas penutup belakang {$name}, memutus konektor daya pada mainboard, dan memasang baterai pengganti secara aman.",
                    'difficulty' => $isFoldable ? 'advanced' : ($isClipBack ? 'easy' : 'moderate'),
                    'estimated_minutes' => $isFoldable ? 75 : ($isClipBack ? 35 : 50),
                    'risk_level' => $isFoldable ? 'high' : ($isClipBack ? 'low' : 'medium'),
                    'prerequisites' => 'Keluarkan baki kartu SIM terlebih dahulu dan pastikan sisa daya baterai berada di bawah 25%.',
                    'warnings' => $isFoldable
                        ? 'Perangkat lipat memiliki dua sel baterai dan fleksibel engsel yang peka; hindari tekanan berlebih pada layar dalam.'
                        : 'Gunakan hanya alat plastik non-konduktif di sekitar konektor baterai dan jangan menekuk sel baterai.',
                    'tool_slugs' => $isClipBack
                        ? ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd']
                        : ['obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                    'part_slugs' => ['baterai-pengganti-oem', 'perekat-seal-layar'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => $isClipBack
                                ? "Keluarkan baki SIM dan buka klip casing belakang {$name}"
                                : "Panaskan dan lepaskan panel penutup belakang {$name}",
                            'content' => $isClipBack
                                ? "Matikan {$name} dan keluarkan slot SIM.\nSelipkan opening pick plastik pada celah tepi bodi lalu geser memutar untuk membuka pengait penutup belakang polikarbonat."
                                : "Matikan {$name} dan keluarkan baki SIM.\nHangatkan tepian panel belakang selama 60 sampai 90 detik, tarik sedikit dengan suction cup, lalu potong jalur lem memakai opening pick plastik.",
                            'image' => 'images/guides/phone-suction-screen.jpg',
                            'gallery_images' => ['images/guides/phone-suction-screen.jpg'],
                            'warning' => 'Perhatikan posisi kabel sensor sidik jari atau koil NFC saat mengangkat penutup belakang.',
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Lepaskan pelindung motherboard atas dan cabut soket baterai',
                            'content' => "Buka seluruh baut Phillips #000 pada bingkai pelindung papan atas.\nAngkat penutup plastik/koil NFC, lalu congkel konektor baterai dari soket mainboard memakai spudger plastik.",
                            'image' => 'images/guides/phone-disconnect-battery.jpg',
                            'gallery_images' => ['images/guides/phone-disconnect-battery.jpg', 'images/guides/phone-adhesive-strips.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Angkat baterai lama dan pasang baterai pengganti',
                            'content' => "Tarik tab penarik baterai secara perlahan; bila lem terasa keras, teteskan sedikit isopropil alkohol 99% di sisi baterai untuk melunakkan perekat.\nPasang baterai baru pada sasis {$name}, sambungkan konektor, uji pengisian daya, dan pasang kembali penutup belakang.",
                            'image' => 'images/guides/phone-install-battery.jpg',
                            'gallery_images' => ['images/guides/phone-install-battery.jpg', 'images/guides/phone-adhesive-strips.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
                [
                    'slug' => "servis-port-pengisian-usb-{$slug}",
                    'problem_id' => $problems['hp-tidak-bisa-dicas'] ?? null,
                    'user_id' => $demoUserId,
                    'is_community' => true,
                    'title' => "Perbaikan & Penggantian Sub-Board Port Pengisian {$name}",
                    'summary' => "Prosedur mengatasi {$name} tidak mengisi daya atau konektor longgar melalui pembersihan port dan penggantian papan sub-board bawah.",
                    'difficulty' => 'easy',
                    'estimated_minutes' => 40,
                    'risk_level' => 'low',
                    'prerequisites' => 'Matikan perangkat dan keluarkan baki kartu SIM sebelum membuka penutup belakang.',
                    'warnings' => 'Pastikan kabel koaksial antena sinyal dipasang kembali tepat pada jalurnya agar sinyal seluler tidak hilang.',
                    'tool_slugs' => ['obeng-phillips-000', 'heat-gun-hair-dryer', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd', 'kuas-halus-blower'],
                    'part_slugs' => ['modul-port-usb-c', 'perekat-seal-layar'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Bersihkan rongga konektor dan buka penutup belakang {$name}",
                            'content' => "Bersihkan serat debu yang memadat di dalam port memakai pinset non-konduktif dan kuas halus.\nBila pengisian tetap terputus, buka penutup belakang {$name} menggunakan opening pick plastik.",
                            'image' => 'images/guides/phone-disconnect-battery.jpg',
                            'gallery_images' => ['images/guides/phone-disconnect-battery.jpg', 'images/guides/phone-suction-screen.jpg'],
                            'warning' => 'Jangan mengorek lidah pin tengah port USB dengan jarum logam.',
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Putuskan daya baterai dan buka modul speaker bawah',
                            'content' => "Lepas baut Phillips penutup atas untuk mencabut soket baterai terlebih dahulu.\nSelanjutnya buka baut modul speaker di bagian bawah perangkat hingga papan pengisian (daughterboard) terlihat.",
                            'image' => 'images/guides/phone-disconnect-battery.jpg',
                            'gallery_images' => ['images/guides/phone-disconnect-battery.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Pasang modul sub-board baru dan uji arus pengisian',
                            'content' => "Cabut fleksibel penghubung utama dan kepala kabel antena koaksial memakai spudger, lalu angkat sub-board lama.\nPasang sub-board baru, kencangkan kembali modul speaker, sambungkan baterai, dan uji pengisian cepat sebelum merapatkan penutup belakang.",
                            'image' => 'images/guides/phone-install-battery.jpg',
                            'gallery_images' => ['images/guides/phone-install-battery.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
            ];
        }

        // =========================================================
        // 2. TABLET
        // =========================================================
        if ($cat === 'tablet') {
            $isBackClipTablet = str_contains($specBlob, 'penutup belakang');

            return [
                [
                    'slug' => "penggantian-layar-tablet-{$slug}",
                    'problem_id' => $problems['tablet-layar-berkedip-ghost-touch'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Prosedur Penggantian Modul Layar {$name}{$model}",
                    'summary' => "Langkah terukur mengganti panel layar dan digitizer {$name} yang retak, berkedip, atau mengalami gangguan sentuh.",
                    'difficulty' => $isBackClipTablet ? 'moderate' : 'advanced',
                    'estimated_minutes' => $isBackClipTablet ? 65 : 85,
                    'risk_level' => $isBackClipTablet ? 'medium' : 'high',
                    'prerequisites' => 'Siapkan permukaan meja kerja rata dan bersih serta kelompokkan seluruh baut internal.',
                    'warnings' => 'Panaskan bezel secara bertahap dan jangan menyelipkan opening pick terlalu dalam di area fleksibel layar maupun kamera depan.',
                    'tool_slugs' => ['obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                    'part_slugs' => ['modul-layar-pengganti', 'perekat-seal-layar'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Lunakkan perekat bezel dan sisipkan opening pick pada {$name}",
                            'content' => "Matikan {$name} sepenuhnya.\nHangatkan keempat tepi bingkai layar pada suhu sekitar 65 derajat Celcius, angkat celah awal memakai suction cup, lalu sisipkan beberapa opening pick plastik di sekeliling bezel.",
                            'image' => 'images/guides/tablet-opening-pick.jpg',
                            'gallery_images' => ['images/guides/tablet-opening-pick.jpg', 'images/guides/phone-suction-screen.jpg'],
                            'warning' => 'Gunakan kacamata pelindung bila kaca layar lama sudah retak serpihan.',
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Buka pelat konektor dan putuskan jalur baterai terlebih dahulu',
                            'content' => "Angkat panel layar perlahan tanpa menarik kabel fleksibelnya.\nLepaskan baut Phillips pada pelat penahan soket, putuskan jalur baterai memakai spudger plastik, baru kemudian lepaskan soket kabel layar.",
                            'image' => 'images/guides/phone-disconnect-battery.jpg',
                            'gallery_images' => ['images/guides/phone-disconnect-battery.jpg'],
                            'warning' => 'Melepas soket layar saat baterai masih aktif berisiko merusak lampu latar (backlight circuit).',
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Uji modul layar baru dan rekatkan ulang bingkai tablet',
                            'content' => "Sambungkan modul layar pengganti dan uji fungsi tampilan serta sentuhan di seluruh sudut layar.\nBersihkan sisa perekat lama di tepian sasis memakai isopropil alkohol 99%, pasang perekat bezel baru, dan rapatkan layar secara merata.",
                            'image' => 'images/guides/tablet-opening-pick.jpg',
                            'gallery_images' => ['images/guides/tablet-opening-pick.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
                [
                    'slug' => "penggantian-baterai-tablet-{$slug}",
                    'problem_id' => $problems['tablet-baterai-drop'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Penggantian Baterai Li-Polymer {$name}{$model}",
                    'summary' => "Panduan mengganti baterai internal {$name} yang cepat habis, lambat terisi, atau mengalami penurunan kapasitas.",
                    'difficulty' => $isBackClipTablet ? 'easy' : 'moderate',
                    'estimated_minutes' => $isBackClipTablet ? 45 : 75,
                    'risk_level' => 'medium',
                    'prerequisites' => 'Kosongkan baterai tablet hingga di bawah 25% sebelum memulai pembongkaran.',
                    'warnings' => 'Sel baterai tablet berukuran lebar; gunakan pelarut alkohol secukupnya dan kartu plastik lebar agar sel tidak terlipat.',
                    'tool_slugs' => ['obeng-phillips-000', 'heat-gun-hair-dryer', 'suction-cup', 'opening-pick-plastik', 'spudger-plastik', 'isopropil-alkohol-99'],
                    'part_slugs' => ['baterai-pengganti-oem', 'perekat-seal-layar'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => $isBackClipTablet
                                ? "Buka penutup belakang klip pada {$name}"
                                : "Buka panel layar depan {$name} dengan pemanasan merata",
                            'content' => $isBackClipTablet
                                ? "Keluarkan baki microSD/SIM bila tersedia, lalu gunakan opening pick plastik di sepanjang sambungan tepi untuk melepas klip penutup belakang {$name}."
                                : "Panaskan sekeliling bezel layar {$name} secara merata dan potong jalur perekat memakai opening pick plastik hingga panel dapat dibuka perlahan.",
                            'image' => 'images/guides/tablet-opening-pick.jpg',
                            'gallery_images' => ['images/guides/tablet-opening-pick.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Putuskan konektor baterai dari papan utama',
                            'content' => "Lepaskan baut pengikat braket konektor menggunakan obeng Phillips #000.\nAngkat atau geser konektor baterai menjauhi mainboard memakai spudger plastik non-konduktif.",
                            'image' => 'images/guides/phone-disconnect-battery.jpg',
                            'gallery_images' => ['images/guides/phone-disconnect-battery.jpg', 'images/guides/phone-adhesive-strips.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Lepas perekat sel baterai lama dan pasang unit baterai baru',
                            'content' => "Tarik strip perekat baterai atau lunakkan lem di bawah baterai dengan beberapa tetes isopropil alkohol 99%.\nPasang baterai baru sesuai dudukan sasis, hubungkan konektor daya, uji pengisian, dan tutup kembali sasis {$name}.",
                            'image' => 'images/guides/phone-install-battery.jpg',
                            'gallery_images' => ['images/guides/phone-install-battery.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
            ];
        }

        // =========================================================
        // 3. LAPTOP & PC (Deteksi Desktop PC vs Laptop)
        // =========================================================
        if ($cat === 'laptop-pc') {
            $isDesktopPc = isset($specs['Form Factor'])
                || str_contains($specBlob, 'desktop')
                || str_contains($specBlob, 'tower')
                || str_contains($specBlob, 'mini pc')
                || str_contains($specBlob, 'tiny')
                || str_contains($specBlob, 'sff');

            if ($isDesktopPc) {
                return [
                    [
                        'slug' => "perawatan-pendingin-pasta-termal-{$slug}",
                        'problem_id' => $problems['pc-panas-atau-no-display'] ?? null,
                        'user_id' => $adminId,
                        'is_community' => false,
                        'title' => "Pembersihan Heatsink & Ganti Pasta Termal CPU {$name}",
                        'summary' => "Prosedur menurunkan suhu prosesor dan kebisingan kipas pada {$name} melalui pembersihan debu sasis dan pembaruan pasta termal.",
                        'difficulty' => 'easy',
                        'estimated_minutes' => 35,
                        'risk_level' => 'low',
                        'prerequisites' => 'Matikan PC sepenuhnya, ubah sakelar daya ke posisi mati, dan cabut kabel listrik utama.',
                        'warnings' => 'Sentuh rangka logam sasis sebelum memegang komponen internal untuk membuang muatan listrik statis.',
                        'tool_slugs' => ['obeng-phillips-000', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                        'part_slugs' => ['pasta-termal-non-konduktif'],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Buka panel akses sasis {$name} dan lepas pendingin CPU",
                                'content' => "Buka sekrup pengunci panel samping atau penutup atas {$name}.\nCabut konektor kabel CPU_FAN dari motherboard, lalu kendurkan empat baut dudukan cooler secara menyilang.",
                                'image' => 'images/guides/pc-cooler-mount.jpg',
                                'gallery_images' => ['images/guides/pc-cooler-mount.jpg', 'images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => 'Putar sedikit dudukan heatsink sebelum mengangkat agar prosesor tidak menempel paksa.',
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Bersihkan sirip heatsink, kipas, dan permukaan prosesor',
                                'content' => "Sapu debu pada bilah kipas dan kisi aluminium memakai kuas halus sambil menahan putaran baling-baling kipas.\nBersihkan residu pasta termal lama pada permukaan IHS CPU dan dasar cooler memakai isopropil alkohol 99%.",
                                'image' => 'images/guides/laptop-fan-cleaning.jpg',
                                'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Aplikasikan pasta termal baru dan kencangkan cooler menyilang',
                                'content' => "Berikan pasta termal non-konduktif seukuran kacang polong kecil di titik tengah prosesor.\nPasang kembali pendingin CPU secara menyilang hingga rata, colokkan kembali kabel CPU_FAN, dan tutup panel sasis {$name}.",
                                'image' => 'images/guides/laptop-thermal-paste.jpg',
                                'gallery_images' => ['images/guides/laptop-thermal-paste.jpg', 'images/guides/pc-cooler-mount.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                    [
                        'slug' => "pemeriksaan-ram-upgrade-ssd-{$slug}",
                        'problem_id' => $problems['pc-panas-atau-no-display'] ?? null,
                        'user_id' => $demoUserId,
                        'is_community' => true,
                        'title' => "Penanganan Gagal Tampil (Reseat RAM) & Upgrade SSD NVMe {$name}",
                        'summary' => "Langkah mengatasi {$name} menyala tanpa tampilan monitor (No Display) dengan membersihkan kontak modul RAM serta memasang SSD M.2 NVMe.",
                        'difficulty' => 'easy',
                        'estimated_minutes' => 25,
                        'risk_level' => 'low',
                        'prerequisites' => 'Cabut kabel listrik AC lalu tekan tombol power 5 detik untuk menguras sisa daya kapasitor PSU.',
                        'warnings' => 'Pastikan takik (notch) keping RAM dan SSD M.2 sejajar dengan slot sebelum menekan masuk.',
                        'tool_slugs' => ['obeng-phillips-000', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                        'part_slugs' => [],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Buka penutup sasis {$name} dan lepaskan klip pengunci RAM",
                                'content' => "Buka panel akses {$name} hingga slot memori terlihat jelas.\nTekan pengait di ujung slot DIMM/SO-DIMM lalu tarik keping RAM lurus keluar.",
                                'image' => 'images/guides/pc-cooler-mount.jpg',
                                'gallery_images' => ['images/guides/pc-cooler-mount.jpg'],
                                'warning' => 'Pegang keping RAM pada sisi tepi PCB dan hindari menyentuh pin emas secara langsung.',
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Bersihkan pin kontak RAM dan pasang SSD M.2 NVMe',
                                'content' => "Usap pin emas RAM memakai kain microfiber dengan sedikit isopropil alkohol 99% serta tiup debu pada slot memori.\nUntuk menambah penyimpanan, masukkan keping SSD M.2 NVMe dengan sudut 30 derajat ke slot M.2 lalu kunci dengan sekrup standoff.",
                                'image' => 'images/guides/macbook-battery-disconnect.jpg',
                                'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Pasang ulang RAM hingga berbunyi klik dan uji boot ke BIOS',
                                'content' => "Tekan kembali keping RAM secara merata di kedua ujung hingga pengait mengunci rapat.\nHubungkan kabel monitor dan listrik, nyalakan {$name}, lalu pastikan kapasitas RAM dan SSD terbaca normal di menu BIOS.",
                                'image' => 'images/guides/laptop-fan-cleaning.jpg',
                                'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                ];
            }

            // Laptop (ASUS, Acer, Lenovo, MSI)
            $screwType = str_contains($specBlob, 'torx') ? 'Torx presisi' : 'Phillips';
            $isDualFan = str_contains($specBlob, 'dual') || str_contains($specBlob, 'tri-fan') || str_contains($specBlob, 'gaming') || str_contains($specBlob, 'legion') || str_contains($specBlob, 'nitro') || str_contains($specBlob, 'predator') || str_contains($specBlob, 'rog') || str_contains($specBlob, 'tuf') || str_contains($specBlob, 'katana');

            return [
                [
                    'slug' => "pembersihan-kipas-pasta-termal-{$slug}",
                    'problem_id' => $problems['laptop-overheating-kipas-berisik'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Pembersihan Kipas & Penggantian Pasta Termal {$name}{$model}",
                    'summary' => "Panduan mengatasi suhu panas berlebih dan kipas bising pada {$name} dengan membersihkan debu sirip heatsink serta memperbarui pasta termal.",
                    'difficulty' => $isDualFan ? 'moderate' : 'easy',
                    'estimated_minutes' => $isDualFan ? 50 : 40,
                    'risk_level' => $isDualFan ? 'medium' : 'low',
                    'prerequisites' => 'Lakukan Shut Down penuh pada sistem operasi, cabut adaptor charger, dan siapkan wadah pemisah sekrup.',
                    'warnings' => 'Wajib memutus konektor baterai internal dari motherboard sebelum membuka baut modul heatsink logam.',
                    'tool_slugs' => ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                    'part_slugs' => ['pasta-termal-non-konduktif'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Lepaskan sekrup {$screwType} dan buka penutup bawah {$name}",
                            'content' => "Letakkan {$name} terbalik di atas alas kerja bersih.\nLepas seluruh sekrup {$screwType} pada casing bawah, kemudian selipkan opening pick plastik di sepanjang sambungan palmrest untuk membuka klip penutup.",
                            'image' => 'images/guides/laptop-bottom-cover.jpg',
                            'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                            'warning' => 'Catat posisi sekrup panjang dan pendek agar tidak menembus bodi atas saat dipasang ulang.',
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Cabut soket baterai internal dari motherboard',
                            'content' => "Gunakan spudger plastik untuk mendorong atau mengangkat soket kabel baterai menjauhi konektor motherboard.\nTekan tombol daya selama 5 detik untuk mengosongkan sisa muatan listrik pada papan utama.",
                            'image' => 'images/guides/macbook-battery-disconnect.jpg',
                            'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => $isDualFan
                                ? 'Bersihkan kedua kipas pendingin dan kisi ventilasi pembuangan'
                                : 'Bersihkan bilah kipas pendingin dan sirip pembuangan panas',
                            'content' => "Tahan putaran bilah kipas dengan jari lalu bersihkan gumpalan debu pada bilah kipas serta celah sirip tembaga menggunakan kuas halus dan semprotan udara.",
                            'image' => 'images/guides/laptop-fan-cleaning.jpg',
                            'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg', 'images/guides/laptop-thermal-paste.jpg'],
                            'warning' => 'Jangan membiarkan kipas berputar bebas akibat tiupan kencang karena dapat merusak komponen penggerak kipas.',
                        ],
                        [
                            'step_number' => 4,
                            'title' => 'Aplikasikan pasta termal baru dan rakit kembali heatsink',
                            'content' => "Buka sekrup bernomor pada heatsink, bersihkan sisa pasta kering dengan isopropil alkohol 99%, lalu oleskan pasta termal non-konduktif baru di tengah die chip.\nKencangkan kembali sekrup sesuai urutan angka, sambungkan baterai, dan rapatkan penutup bawah.",
                            'image' => 'images/guides/laptop-thermal-paste.jpg',
                            'gallery_images' => ['images/guides/laptop-thermal-paste.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
                [
                    'slug' => "penggantian-baterai-laptop-{$slug}",
                    'problem_id' => $problems['laptop-baterai-tidak-mengisi'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Penggantian Baterai Internal {$name}{$model}",
                    'summary' => "Langkah mengganti baterai internal {$name} yang sudah drop atau hanya bisa menyala saat terhubung ke adaptor daya.",
                    'difficulty' => 'easy',
                    'estimated_minutes' => 30,
                    'risk_level' => 'low',
                    'prerequisites' => 'Matikan laptop sepenuhnya dan lepaskan kabel pengisi daya serta seluruh aksesori eksternal.',
                    'warnings' => 'Pastikan kode tegangan (Wh/V) baterai pengganti sesuai dengan spesifikasi asli pabrik.',
                    'tool_slugs' => ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik'],
                    'part_slugs' => ['baterai-laptop-internal'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Buka penutup sasis bawah {$name}",
                            'content' => "Lepaskan seluruh baut penutup bawah memakai obeng {$screwType} yang sesuai.\nAngkat penutup bawah mulai dari tepi engsel belakang menggunakan opening pick plastik.",
                            'image' => 'images/guides/macbook-battery-disconnect.jpg',
                            'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg', 'images/guides/laptop-bottom-cover.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Putuskan kabel baterai dan buka baut pengikat rangka baterai',
                            'content' => "Tarik konektor kabel baterai secara sejajar dari soket motherboard memakai spudger plastik.\nLepaskan baut Phillips pengunci unit baterai dan periksa jalur kabel speaker yang melintas di tepi baterai.",
                            'image' => 'images/guides/macbook-battery-disconnect.jpg',
                            'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Pasang baterai internal baru dan kalibrasi pengisian awal',
                            'content' => "Letakkan baterai pengganti tepat pada pin penunjuk sasis, kencangkan kembali baut penahannya, lalu hubungkan konektor baterai hingga rapat.\nTutup kembali casing bawah {$name} dan isi penuh daya baterai sebelum pemakaian normal.",
                            'image' => 'images/guides/laptop-bottom-cover.jpg',
                            'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
            ];
        }

        // =========================================================
        // 4. MAC
        // =========================================================
        if ($cat === 'mac') {
            $isImac = str_contains($slug, 'imac');
            $isMacDesktop = str_contains($slug, 'mac-mini') || str_contains($slug, 'mac-studio');

            if ($isImac) {
                return [
                    [
                        'slug' => "pembukaan-layar-pembersihan-kipas-{$slug}",
                        'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                        'user_id' => $adminId,
                        'is_community' => false,
                        'title' => "Pembukaan Perekat Layar & Pembersihan Kipas Internal {$name}",
                        'summary' => "Prosedur membuka strip perekat panel Retina pada {$name} untuk membersihkan debu kipas pendingin internal secara menyeluruh.",
                        'difficulty' => 'advanced',
                        'estimated_minutes' => 75,
                        'risk_level' => 'high',
                        'prerequisites' => 'Cabut kabel daya magnetik, tunggu 10 menit, dan siapkan set strip perekat layar khusus iMac pengganti.',
                        'warnings' => 'Tahan panel layar saat membuka celah atas karena dua kabel fleksibel display masih terhubung ke papan utama.',
                        'tool_slugs' => ['opening-pick-plastik', 'spudger-plastik', 'obeng-phillips-000', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                        'part_slugs' => ['perekat-seal-layar'],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Potong jalur strip perekat di tepi kiri, atas, dan kanan layar {$name}",
                                'content' => "Jalankan roda pemotong atau opening pick tipis di sepanjang celah antara kaca layar dan bingkai aluminium dengan kedalaman terkontrol maksimal 5 mm.",
                                'image' => 'images/guides/tablet-opening-pick.jpg',
                                'gallery_images' => ['images/guides/tablet-opening-pick.jpg'],
                                'warning' => 'Hindari menekan area kamera FaceTime di bagian tengah atas layar.',
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Lepaskan kabel fleksibel layar dan angkat panel Retina',
                                'content' => "Miringkan bagian atas layar sekitar 25 derajat, lepaskan pengunci konektor daya lampu latar dan data tampilan memakai spudger plastik, lalu angkat layar ke tempat aman.",
                                'image' => 'images/guides/macbook-battery-disconnect.jpg',
                                'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Bersihkan modul kipas blower dan pasang strip perekat layar baru',
                                'content' => "Bersihkan seluruh debu pada kipas blower dan saluran udara bawah dengan kuas anti-statis.\nKupas sisa busa perekat lama hingga bersih menggunakan isopropil alkohol 99%, tempelkan strip perekat baru, sambungkan kabel layar, dan tekan rapat.",
                                'image' => 'images/guides/laptop-fan-cleaning.jpg',
                                'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                    [
                        'slug' => "perawatan-termal-komponen-internal-{$slug}",
                        'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                        'user_id' => $demoUserId,
                        'is_community' => true,
                        'title' => "Perawatan Sistem Pendingin & Pemeriksaan Papan Daya {$name}",
                        'summary' => "Panduan memeriksa jalur termal, kebersihan sirip pendingin, dan kondisi soket internal pada {$name}.",
                        'difficulty' => 'moderate',
                        'estimated_minutes' => 50,
                        'risk_level' => 'medium',
                        'prerequisites' => 'Pastikan unit sudah terputus dari sumber listrik minimal 15 menit.',
                        'warnings' => 'Jangan menyentuh kapasitor terbuka pada papan catu daya internal.',
                        'tool_slugs' => ['opening-pick-plastik', 'spudger-plastik', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                        'part_slugs' => ['pasta-termal-non-konduktif'],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Akses ruang sasis dalam {$name}",
                                'content' => "Setelah panel akses dibuka dan diletakkan di alas empuk, petakan posisi kipas pendingin serta jalur pembuangan udara di sisi bawah dagu sasis.",
                                'image' => 'images/guides/tablet-opening-pick.jpg',
                                'gallery_images' => ['images/guides/tablet-opening-pick.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Bersihkan sirip heatsink dan kisi ventilasi dagu',
                                'content' => "Gunakan kuas halus dan udara bertekanan rendah untuk mendorong keluar debu dari kisi ventilasi bawah.",
                                'image' => 'images/guides/laptop-fan-cleaning.jpg',
                                'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Perbarui pasta termal heatsink dan rakit kembali',
                                'content' => "Bersihkan pasta lama dengan isopropil alkohol 99%, oleskan lapisan tipis pasta termal baru, pasang kembali heatsink secara merata, dan tutup unit.",
                                'image' => 'images/guides/laptop-thermal-paste.jpg',
                                'gallery_images' => ['images/guides/laptop-thermal-paste.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                ];
            }

            if ($isMacDesktop) {
                return [
                    [
                        'slug' => "pembersihan-kipas-blower-{$slug}",
                        'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                        'user_id' => $adminId,
                        'is_community' => false,
                        'title' => "Pembersihan Kipas Blower & Ventilasi Bawah {$name}{$model}",
                        'summary' => "Langkah membuka penutup bawah dan pelat antena pada {$name} untuk membersihkan penumpukan debu di kipas blower.",
                        'difficulty' => 'easy',
                        'estimated_minutes' => 35,
                        'risk_level' => 'low',
                        'prerequisites' => 'Matikan perangkat, cabut seluruh kabel di panel belakang, dan balikkan di atas kain lembut.',
                        'warnings' => 'Hati-hati saat mengangkat pelat antena logam karena kabel koaksial pendek masih menempel ke logic board.',
                        'tool_slugs' => ['spudger-plastik', 'obeng-phillips-000', 'kuas-halus-blower'],
                        'part_slugs' => [],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Buka penutup dasar dan pelat pelindung bawah {$name}",
                                'content' => "Angkat penutup dasar secara perlahan menggunakan spudger plastik, kemudian lepaskan sekrup pengikat pelat antena logam di bawahnya.",
                                'image' => 'images/guides/laptop-bottom-cover.jpg',
                                'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                                'warning' => 'Jangan menarik pelat bawah secara mendadak agar kabel antena Wi-Fi tidak putus.',
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Bersihkan bilah kipas blower dan terowongan heatsink',
                                'content' => "Lepaskan sekrup modul kipas blower, tahan putaran roda kipas, lalu bersihkan debu halus pada bilah dan sirip pembuangan belakang memakai kuas anti-statis.",
                                'image' => 'images/guides/laptop-fan-cleaning.jpg',
                                'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Pasang ulang kipas, pelat antena, dan penutup dasar',
                                'content' => "Pastikan soket kipas dan konektor antena terpasang rapat, kencangkan kembali seluruh sekrup, dan tekan penutup bawah hingga rata.",
                                'image' => 'images/guides/pc-cooler-mount.jpg',
                                'gallery_images' => ['images/guides/pc-cooler-mount.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                    [
                        'slug' => "pemeriksaan-daya-termal-{$slug}",
                        'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                        'user_id' => $demoUserId,
                        'is_community' => true,
                        'title' => "Pemeriksaan Modul Daya Internal & Sirkulasi Termal {$name}",
                        'summary' => "Panduan memeriksa kebersihan jalur udara masuk dan konektor modul catu daya internal pada {$name}.",
                        'difficulty' => 'moderate',
                        'estimated_minutes' => 45,
                        'risk_level' => 'medium',
                        'prerequisites' => 'Diamkan perangkat tanpa aliran listrik minimal 15 menit sebelum membuka ruang dalam.',
                        'warnings' => 'Gunakan alat plastik non-konduktif saat menyentuh soket di sekitar modul PSU internal.',
                        'tool_slugs' => ['spudger-plastik', 'obeng-phillips-000', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                        'part_slugs' => [],
                        'steps' => [
                            [
                                'step_number' => 1,
                                'title' => "Lepas penutup bawah {$name}",
                                'content' => "Buka penutup bawah serta sekrup pelat pelindung dengan hati-hati sambil memiringkan pelat ke samping kabel antena.",
                                'image' => 'images/guides/laptop-bottom-cover.jpg',
                                'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 2,
                                'title' => 'Periksa kekencangan soket daya dan sensor suhu kipas',
                                'content' => "Periksa konektor daya utama dan kabel kipas pada logic board menggunakan spudger plastik untuk memastikan tidak ada oksidasi maupun soket longgar.",
                                'image' => 'images/guides/macbook-battery-disconnect.jpg',
                                'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                                'warning' => null,
                            ],
                            [
                                'step_number' => 3,
                                'title' => 'Bersihkan kisi intake melingkar dan tutup kembali sasis',
                                'content' => "Sapu bersih cincin saluran udara masuk di sekeliling dasar sasis, kemudian pasang kembali pelat antena dan penutup bawah.",
                                'image' => 'images/guides/laptop-fan-cleaning.jpg',
                                'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                                'warning' => null,
                            ],
                        ],
                    ],
                ];
            }

            // MacBook Air & MacBook Pro
            $hasActiveFan = str_contains($slug, 'macbook-pro');

            return [
                [
                    'slug' => "penggantian-baterai-{$slug}",
                    'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Cara Mengganti Baterai Internal {$name}{$model}",
                    'summary' => "Prosedur membuka penutup bawah Pentalobe P5, memutus soket manajemen daya baterai, dan mengganti sel baterai pada {$name}.",
                    'difficulty' => 'moderate',
                    'estimated_minutes' => 60,
                    'risk_level' => 'medium',
                    'prerequisites' => 'Turunkan kapasitas baterai di bawah 25% dan matikan fitur Auto-Boot atau pastikan perangkat benar-benar mati.',
                    'warnings' => 'Hindari meneteskan alkohol ke area celah trackpad dan jangan menekuk sel baterai Li-Polymer.',
                    'tool_slugs' => ['obeng-pentalobe-p5', 'obeng-phillips-000', 'spudger-plastik', 'pinset-esd', 'isopropil-alkohol-99'],
                    'part_slugs' => ['baterai-laptop-internal'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Lepaskan baut Pentalobe P5 dan buka casing bawah {$name}",
                            'content' => "Balikkan {$name} di atas alas anti-statis.\nLepas seluruh baut Pentalobe P5 sambil memisahkan ukuran baut depan dan belakang, lalu lepaskan klip pengunci penutup bawah.",
                            'image' => 'images/guides/laptop-bottom-cover.jpg',
                            'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Putuskan fleksibel data baterai dan sekrup lidah daya',
                            'content' => "Angkat tuas pengunci kecil pada soket fleksibel data baterai memakai spudger plastik, kemudian buka sekrup penahan terminal daya baterai.",
                            'image' => 'images/guides/macbook-battery-disconnect.jpg',
                            'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                            'warning' => 'Jangan menyentuh papan sirkuit dengan obeng logam sebelum terminal baterai terlepas.',
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Tarik strip perekat baterai dan pasang paket baterai baru',
                            'content' => "Tarik satu per satu strip perekat putih di bawah sel baterai dengan sudut datar menggunakan pinset ESD.\nPasang paket baterai pengganti, sambungkan kembali terminal daya serta fleksibel data, lalu pasang penutup bawah.",
                            'image' => 'images/guides/phone-adhesive-strips.jpg',
                            'gallery_images' => ['images/guides/phone-adhesive-strips.jpg', 'images/guides/macbook-battery-disconnect.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
                [
                    'slug' => "perawatan-port-pendingin-{$slug}",
                    'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                    'user_id' => $demoUserId,
                    'is_community' => true,
                    'title' => $hasActiveFan
                        ? "Pembersihan Kipas Ganda & Pemeriksaan Papan Port USB-C {$name}"
                        : "Pemeriksaan Papan Port USB-C Modular & Perawatan Internal {$name}",
                    'summary' => $hasActiveFan
                        ? "Panduan membersihkan debu pada kipas pendingin internal serta memeriksa modul port USB-C/MagSafe pada {$name}."
                        : "Panduan melepas dan mengganti papan port USB-C/Thunderbolt modular yang longgar atau gagal mengisi daya pada {$name}.",
                    'difficulty' => 'moderate',
                    'estimated_minutes' => 45,
                    'risk_level' => 'low',
                    'prerequisites' => 'Matikan MacBook sepenuhnya dan lepaskan semua kabel pengisi daya serta hub USB-C.',
                    'warnings' => 'Selalu lepaskan konektor data baterai terlebih dahulu sebelum membuka baut papan port I/O.',
                    'tool_slugs' => ['obeng-pentalobe-p5', 'obeng-phillips-000', 'spudger-plastik', 'pinset-esd', 'kuas-halus-blower'],
                    'part_slugs' => ['modul-port-usb-c'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Buka penutup bawah aluminium {$name}",
                            'content' => "Lepaskan baut Pentalobe P5 di sekeliling penutup bawah lalu tarik perlahan pelat bawah hingga klip samping terbuka.",
                            'image' => 'images/guides/laptop-bottom-cover.jpg',
                            'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Putuskan konektor baterai dan periksa papan port USB-C samping',
                            'content' => "Putuskan jalur daya baterai memakai spudger plastik.\nBuka braket penahan konektor I/O Board untuk memeriksa atau mengganti modul port USB-C yang aus.",
                            'image' => 'images/guides/macbook-battery-disconnect.jpg',
                            'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => $hasActiveFan
                                ? 'Bersihkan kipas blower internal dan pasang ulang casing'
                                : 'Bersihkan kontak ruang dalam dan kunci kembali penutup bawah',
                            'content' => $hasActiveFan
                                ? "Sapu debu pada kedua kipas blower dan saluran ventilasi engsel dengan kuas halus, hubungkan ulang baterai, lalu pasang baut Pentalobe P5."
                                : "Bersihkan debu halus di sekitar engsel dan gasket EMI menggunakan kuas lembut, sambungkan kembali baterai, lalu kunci penutup bawah.",
                            'image' => 'images/guides/laptop-fan-cleaning.jpg',
                            'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
            ];
        }

        // =========================================================
        // 5. CONSOLE (Sony, Nintendo, Microsoft, Valve)
        // =========================================================
        $isHandheld = $brand === 'nintendo' || $brand === 'valve';

        if ($isHandheld) {
            return [
                [
                    'slug' => "servis-analog-baterai-{$slug}",
                    'problem_id' => $problems['console-overheat-atau-drift'] ?? null,
                    'user_id' => $adminId,
                    'is_community' => false,
                    'title' => "Perbaikan Stik Analog Drift & Pemeriksaan Baterai {$name}",
                    'summary' => "Langkah membuka casing belakang {$name}, memutus konektor baterai, dan mengganti modul stik analog yang bergerak sendiri (drift).",
                    'difficulty' => 'moderate',
                    'estimated_minutes' => 45,
                    'risk_level' => 'low',
                    'prerequisites' => 'Wajib mengeluarkan kartu microSD dan kaset gim dari slot sebelum membuka penutup belakang.',
                    'warnings' => 'Lupa mencabut kartu microSD sebelum mengangkat casing belakang dapat mematahkan kartu microSD menjadi dua.',
                    'tool_slugs' => ['obeng-phillips-000', 'opening-pick-plastik', 'spudger-plastik', 'pinset-esd'],
                    'part_slugs' => ['baterai-pengganti-oem'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Keluarkan kartu microSD dan buka sekrup penutup belakang {$name}",
                            'content' => "Matikan penuh {$name} dan pastikan slot microSD sudah kosong.\nLepaskan sekrup pada penutup belakang lalu buka klip casing secara perlahan memakai opening pick plastik.",
                            'image' => 'images/guides/laptop-bottom-cover.jpg',
                            'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                            'warning' => 'Buka casing perlahan bila terdapat pita kabel tombol bahu di bagian dalam.',
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Lepas pelat pelindung logam dan cabut soket baterai',
                            'content' => "Buka baut pelindung tameng logam internal bila ada, lalu tarik konektor kabel baterai lurus keluar menggunakan spudger plastik.",
                            'image' => 'images/guides/macbook-battery-disconnect.jpg',
                            'gallery_images' => ['images/guides/macbook-battery-disconnect.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Ganti modul stik analog modular dan uji kalibrasi',
                            'content' => "Buka pengait ZIF pita fleksibel modul analog dengan ujung pinset atau spudger, lepaskan sekrup modul analog, dan pasang unit baru tanpa solder.\nSambungkan kembali baterai, tutup casing {$name}, dan jalankan menu kalibrasi stik di pengaturan sistem.",
                            'image' => 'images/guides/phone-install-battery.jpg',
                            'gallery_images' => ['images/guides/phone-install-battery.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
                [
                    'slug' => "pembersihan-kipas-termal-{$slug}",
                    'problem_id' => $problems['console-overheat-atau-drift'] ?? null,
                    'user_id' => $demoUserId,
                    'is_community' => true,
                    'title' => "Pembersihan Kipas Internal & Perawatan Termal {$name}",
                    'summary' => "Prosedur membersihkan ventilasi kipas dan memperbarui pasta termal prosesor pada konsol genggam {$name} agar suhu stabil.",
                    'difficulty' => 'moderate',
                    'estimated_minutes' => 45,
                    'risk_level' => 'medium',
                    'prerequisites' => 'Matikan perangkat, keluarkan microSD, dan tunggu hingga bodi benar-benar dingin.',
                    'warnings' => 'Jangan menekan pipa heatpipe tembaga terlalu keras karena mudah bengkok.',
                    'tool_slugs' => ['obeng-phillips-000', 'spudger-plastik', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                    'part_slugs' => ['pasta-termal-non-konduktif'],
                    'steps' => [
                        [
                            'step_number' => 1,
                            'title' => "Buka casing belakang {$name} dan putuskan baterai",
                            'content' => "Lepaskan sekrup casing belakang, angkat pelat pelindung dalam, dan cabut soket baterai memakai spudger plastik.",
                            'image' => 'images/guides/laptop-bottom-cover.jpg',
                            'gallery_images' => ['images/guides/laptop-bottom-cover.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 2,
                            'title' => 'Bersihkan debu pada kipas blower mini dan ventilasi atas',
                            'content' => "Gunakan kuas halus anti-statis untuk mengangkat debu yang menempel di bilah kipas dan kisi pembuangan udara panas.",
                            'image' => 'images/guides/laptop-fan-cleaning.jpg',
                            'gallery_images' => ['images/guides/laptop-fan-cleaning.jpg'],
                            'warning' => null,
                        ],
                        [
                            'step_number' => 3,
                            'title' => 'Ganti pasta termal chip utama dan pasang kembali tameng pelindung',
                            'content' => "Lepaskan tiga sekrup heatpipe, bersihkan pasta lama dengan alkohol 99%, oleskan pasta termal baru secukupnya, lalu rakit kembali seluruh pelat pelindung {$name}.",
                            'image' => 'images/guides/laptop-thermal-paste.jpg',
                            'gallery_images' => ['images/guides/laptop-thermal-paste.jpg'],
                            'warning' => null,
                        ],
                    ],
                ],
            ];
        }

        // Home Console (Sony PlayStation 5/4, Microsoft Xbox Series/One)
        return [
            [
                'slug' => "pembersihan-kipas-debu-{$slug}",
                'problem_id' => $problems['console-overheat-atau-drift'] ?? null,
                'user_id' => $adminId,
                'is_community' => false,
                'title' => "Pembersihan Kipas Pendingin & Saluran Ventilasi {$name}",
                'summary' => "Langkah aman membuka panel penutup {$name} untuk membersihkan penumpukan debu di kipas utama dan heatsink guna mencegah overheat.",
                'difficulty' => 'easy',
                'estimated_minutes' => 30,
                'risk_level' => 'low',
                'prerequisites' => 'Matikan konsol sepenuhnya, cabut kabel HDMI dan kabel listrik, lalu diamkan 15 menit hingga dingin.',
                'warnings' => 'Tahan bilah kipas saat menyedot atau menyapu debu agar putaran bebas tidak menghasilkan arus balik ke mainboard.',
                'tool_slugs' => ['obeng-phillips-000', 'spudger-plastik', 'kuas-halus-blower'],
                'part_slugs' => [],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => "Buka pelat penutup sasis luar {$name}",
                        'content' => "Letakkan {$name} di atas permukaan datar beralas kain.\nLepaskan panel penutup sesuai mekanisme klip atau sekrup belakang konsol hingga kisi kipas utama terlihat jelas.",
                        'image' => 'images/guides/console-plate-removal.jpg',
                        'gallery_images' => ['images/guides/console-plate-removal.jpg', 'images/guides/console-fan-dust.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Bersihkan bilah kipas utama dan rongga penangkap debu',
                        'content' => "Sapu bersih gumpalan debu pada bilah kipas, kisi ventilasi masuk, dan sirip pendingin menggunakan kuas halus serta penyedot debu daya rendah.",
                        'image' => 'images/guides/console-fan-dust.jpg',
                        'gallery_images' => ['images/guides/console-fan-dust.jpg', 'images/guides/console-plate-removal.jpg'],
                        'warning' => 'Jangan menjatuhkan baut kecil ke dalam rongga catu daya konsol.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Pasang kembali penutup konsol dan uji sirkulasi udara',
                        'content' => "Pastikan pelat penutup terkunci rata di seluruh pengaitnya, hubungkan kembali kabel, dan tempatkan konsol di area rak dengan ruang udara minimal 10 cm di belakang.",
                        'image' => 'images/guides/console-plate-removal.jpg',
                        'gallery_images' => ['images/guides/console-plate-removal.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
            [
                'slug' => "perawatan-penyimpanan-termal-{$slug}",
                'problem_id' => $problems['console-overheat-atau-drift'] ?? null,
                'user_id' => $demoUserId,
                'is_community' => true,
                'title' => "Perawatan Ruang Penyimpanan SSD/HDD & Inspeksi Termal {$name}",
                'summary' => "Panduan memeriksa atau meningkatkan media penyimpanan pada {$name} sekaligus memastikan aliran panas APU tetap optimal.",
                'difficulty' => 'easy',
                'estimated_minutes' => 35,
                'risk_level' => 'low',
                'prerequisites' => 'Cadangkan data penyimpanan gim ke penyimpanan eksternal atau cloud sebelum melepas drive.',
                'warnings' => 'Gunakan heatsink SSD tipis yang sesuai spesifikasi ruang slot ekspansi konsol.',
                'tool_slugs' => ['obeng-phillips-000', 'kuas-halus-blower', 'isopropil-alkohol-99'],
                'part_slugs' => ['pasta-termal-non-konduktif'],
                'steps' => [
                    [
                        'step_number' => 1,
                        'title' => "Buka penutup ruang ekspansi penyimpanan {$name}",
                        'content' => "Setelah kabel daya dilepas dan pelat luar dibuka, lepaskan sekrup penutup bay penyimpanan menggunakan obeng presisi.",
                        'image' => 'images/guides/console-plate-removal.jpg',
                        'gallery_images' => ['images/guides/console-plate-removal.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Bersihkan debu sekitar ruang drive dan saluran kipas',
                        'content' => "Bersihkan debu halus di sekitar kompartemen penyimpanan dan jalur udara kipas memakai kuas halus agar panas SSD tidak terjebak.",
                        'image' => 'images/guides/console-fan-dust.jpg',
                        'gallery_images' => ['images/guides/console-fan-dust.jpg'],
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Kunci modul penyimpanan dengan standoff dan tutup panel sasis',
                        'content' => "Pasang modul penyimpanan tepat pada dudukan sekrup standoff, tutup pelat pelindung logam, lalu pasang kembali panel luar {$name}.",
                        'image' => 'images/guides/laptop-thermal-paste.jpg',
                        'gallery_images' => ['images/guides/laptop-thermal-paste.jpg'],
                        'warning' => null,
                    ],
                ],
            ],
        ];
    }
}
