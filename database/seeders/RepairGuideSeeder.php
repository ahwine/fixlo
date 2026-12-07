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
                        'title' => 'Matikan iPhone dan lepas dua baut Pentalobe bawah',
                        'content' => 'Matikan perangkat sepenuhnya. Gunakan obeng Pentalobe P2 untuk melepas dua baut berukuran 6,8 mm di sisi kanan dan kiri port Lightning.',
                        'warning' => 'Gunakan ujung obeng yang pas agar kepala baut tidak aus.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Panaskan tepi layar dan buka perekat dengan suction cup',
                        'content' => 'Panaskan bagian tepi bawah layar selama sekitar 60 detik memakai pengering rambut. Tempelkan suction cup di tepi bawah lalu tarik perlahan sambil menyelipkan opening pick plastik mengelilingi bingkai.',
                        'warning' => 'Jangan memasukkan opening pick lebih dari 3 mm agar tidak merusak kabel fleksibel Face ID di sisi atas.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Lepas pelat pelindung dan putuskan konektor baterai',
                        'content' => 'Buka layar ke arah kiri seperti membuka buku. Lepaskan baut pelat pelindung konektor baterai memakai obeng Phillips #000, lalu congkel konektor baterai secara vertikal dengan spudger plastik.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 4,
                        'title' => 'Tarik strip perekat dan pasang baterai baru',
                        'content' => 'Gunakan pinset untuk menarik perlahan tiga strip perekat putih di bawah baterai dengan sudut rendah agar tidak putus. Pasang baterai baru beserta perekatnya, sambungkan kembali konektor layar dan baterai, lalu uji nyala sebelum menutup rapat.',
                        'warning' => 'Pasang ulang seal perekat bingkai jika ingin mempertahankan ketahanan cipratan air.',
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
                        'title' => 'Bersihkan debu padat di dalam port USB-C terlebih dahulu',
                        'content' => 'Matikan HP. Gunakan pinset non-logam atau tusuk gigi plastik dan kuas halus untuk mengeluarkan gumpalan debu kain dari dasar lubang USB-C, lalu uji ulang dengan kabel pengisi daya lain.',
                        'warning' => 'Hindari menusuk pin tengah konektor dengan jarum logam.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Buka penutup belakang dan penutup speaker bawah',
                        'content' => 'Jika masalah belum teratasi, panaskan tepi penutup belakang dan buka dengan opening pick. Lepas baut Phillips pada penutup modul speaker bagian bawah.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Lepas kabel fleksibel dan ganti sub-board USB-C',
                        'content' => 'Putuskan terlebih dahulu soket baterai di papan atas. Lepas kabel fleksibel penghubung dan kabel antena koaksial di sub-board bawah, ganti dengan modul USB-C baru, lalu rakit kembali.',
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
                        'content' => 'Matikan perangkat dan keluarkan baki SIM. Selipkan opening pick dari celah bekas baki SIM untuk melepas klip penutup belakang polikarbonat secara memutar.',
                        'warning' => 'Buka penutup belakang secara perlahan karena kabel sidik jari masih menempel ke mesin.',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Buka pelindung motherboard dan cabut konektor baterai',
                        'content' => 'Lepas baut Phillips pada pelindung plastik bagian atas, lepaskan fleksibel sidik jari, lalu congkel konektor baterai memakai spudger plastik.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Tarik tab perekat baterai dan pasang baterai baru',
                        'content' => 'Tarik plastik penarik berwarna hijau di samping baterai ke arah atas secara perlahan hingga baterai terlepas. Pasang baterai baru, rapatkan kembali baut dan casing.',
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
                        'title' => 'Lunakkan perekat di keempat sisi bezel layar',
                        'content' => 'Panaskan tepian bezel tablet secara merata pada suhu sedang (sekitar 60-70 derajat Celcius) agar lem melunak tanpa menguningkan diffuser LCD.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Potong perekat perlahan dengan opening pick',
                        'content' => 'Angkat sedikit sudut layar menggunakan suction cup dan masukkan opening pick tidak lebih dari 4 mm di sekeliling bingkai.',
                        'warning' => 'Berhenti di sisi kabel fleksibel kanan bawah dan dekat kamera depan.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Putuskan konektor baterai sebelum melepas fleksibel layar',
                        'content' => 'Buka layar perlahan, lepas braket pelindung konektor, putuskan daya baterai, lalu lepas dua soket kabel layar dan pasang layar pengganti beserta lem baru.',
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
                        'content' => 'Balikkan laptop di atas alas lembut. Lepas semua baut Phillips di penutup bawah (perhatikan ada baut lebih panjang di sisi engsel). Gunakan opening pick untuk melepas klip penutup bawah.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Cabut konektor baterai terlebih dahulu',
                        'content' => 'Geser pengunci logam atau tarik perlahan soket kabel baterai menjauhi motherboard menggunakan spudger plastik untuk mencegah korsleting.',
                        'warning' => 'Jangan memakai obeng logam saat memutus soket baterai.',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Bersihkan debu pada bilah kipas dan kisi ventilasi',
                        'content' => 'Lepas kabel kipas dan baut penahan kipas. Tahan bilah kipas dengan jari saat menyapu atau meniup debu yang menyumbat kisi heatsink agar bearing kipas tidak rusak.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 4,
                        'title' => 'Ganti pasta termal prosesor dan pasang ulang heatsink',
                        'content' => 'Buka baut heatsink sesuai urutan angka mundur. Bersihkan pasta lama yang mengering di permukaan prosesor dan tembaga heatsink memakai isopropil alkohol 99% dan microfiber. Oleskan pasta termal baru seukuran sebutir beras di tengah chip prosesor, lalu kencangkan baut secara menyilang.',
                        'warning' => null,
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
                        'content' => 'Matikan MacBook Air sepenuhnya. Lepas 10 baut Pentalobe pada casing bawah, lalu angkat penutup dari sisi engsel belakang.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Putuskan soket data dan sekrup daya baterai',
                        'content' => 'Lepas stiker penutup soket baterai, angkat konektor papan data baterai ke atas dengan spudger plastik, lalu buka sekrup pengikat lidah konektor daya.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Lepas strip perekat dan pasang baterai baru',
                        'content' => 'Tarik strip perekat di bawah sel baterai dengan pinset secara perlahan. Bersihkan sisa lem dengan sedikit isopropil alkohol, pasang baterai pengganti, sambungkan ulang soket, dan tutup casing.',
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
                        'title' => 'Buka panel samping casing dan bersihkan debu',
                        'content' => 'Lepas dua sekrup belakang panel samping, geser panel, lalu bersihkan debu pada filter udara, kipas casing, dan sirip pendingin CPU dengan kuas halus.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Lepas kipas pendingin CPU dan bersihkan pasta lama',
                        'content' => 'Cabut kabel CPU_FAN dari motherboard, kendurkan baut dudukan cooler secara menyilang, lalu bersihkan permukaan IHS prosesor memakai isopropil alkohol 99% dan kain microfiber.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Oleskan pasta termal baru dan pasang ulang cooler',
                        'content' => 'Teteskan pasta termal non-konduktif seukuran kacang polong kecil di tengah prosesor, pasang kembali cooler secara merata, dan colokkan kembali kabel CPU_FAN.',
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
                        'content' => 'Letakkan PS5 mendatar di atas kain lembut. Angkat sedikit sudut pelat yang dekat dengan logo PS lalu geser perlahan ke arah bawah hingga pelat terlepas.',
                        'warning' => null,
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Bersihkan dua lubang dust catcher dan kisi kipas',
                        'content' => 'Gunakan kuas halus atau penyedot debu berdaya rendah pada dua lubang segitiga penangkap debu serta kisi-kisi sekitar kipas 120 mm, lalu pasang kembali pelat samping hingga berbunyi klik.',
                        'warning' => null,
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
