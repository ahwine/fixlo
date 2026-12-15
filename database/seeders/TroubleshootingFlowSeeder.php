<?php

namespace Database\Seeders;

use App\Models\DeviceCategory;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\TroubleshootingFlow;
use Illuminate\Database\Seeder;

class TroubleshootingFlowSeeder extends Seeder
{
    public function run(): void
    {
        $hp = DeviceCategory::where('slug', 'handphone')->firstOrFail();
        $tablet = DeviceCategory::where('slug', 'tablet')->firstOrFail();
        $laptop = DeviceCategory::where('slug', 'laptop')->firstOrFail();
        $categories = DeviceCategory::pluck('id', 'slug');

        $problems = Problem::pluck('id', 'slug');
        $guides = RepairGuide::pluck('id', 'slug');

        $flows = [
            [
                'slug' => 'diagnosa-baterai-handphone',
                'device_category_id' => $hp->id,
                'device_id' => null,
                'problem_id' => $problems['hp-baterai-cepat-habis'],
                'name' => 'Diagnosa Baterai & Pengisian Daya Handphone',
                'description' => 'Membedakan apakah baterai cepat habis disebabkan oleh penuaan sel baterai, gangguan port charger, atau aplikasi latar belakang.',
                'status' => 'published',
                'results' => [
                    [
                        'slug' => 'sel-baterai-menurun',
                        'name' => 'Kesehatan Sel Baterai Menurun (Degradasi)',
                        'summary' => 'Sel baterai lithium-ion sudah mengalami penurunan kapasitas sehingga tegangan turun cepat saat beban tinggi atau layar mati.',
                        'severity' => 'medium',
                        'estimated_minutes' => 45,
                        'estimated_cost_min' => 180000,
                        'estimated_cost_max' => 650000,
                        'repairability_score' => 7.5,
                        'affected_component' => 'Baterai Internal',
                        'guide_slugs' => ['ganti-baterai-iphone-13', 'ganti-baterai-realme-3'],
                        'causes' => [
                            ['cause_name' => 'Usia pakai baterai di atas 500 siklus pengisian', 'probability' => 80, 'description' => 'Kapasitas aktual baterai umumnya tersisa di bawah 80% setelah 1,5-2 tahun pemakaian rutin.'],
                            ['cause_name' => 'Sering terpapar panas berlebih saat pengisian', 'probability' => 20, 'description' => 'Bermain gim saat dicas mempercepat kerusakan kimiawi sel baterai.'],
                        ],
                    ],
                    [
                        'slug' => 'gangguan-port-atau-kabel',
                        'name' => 'Gangguan Port Pengisian Daya atau Kabel Adaptor',
                        'summary' => 'Arus pengisian terhambat akibat kotoran menumpuk di dalam port, kabel rusak, atau sub-board konektor mulai aus.',
                        'severity' => 'low',
                        'estimated_minutes' => 30,
                        'estimated_cost_min' => 50000,
                        'estimated_cost_max' => 300000,
                        'repairability_score' => 8.5,
                        'affected_component' => 'Port USB-C / Lightning',
                        'guide_slugs' => ['perbaikan-port-usb-c-redmi-note-12'],
                        'causes' => [
                            ['cause_name' => 'Debu dan serat kain menyumbat konektor', 'probability' => 65, 'description' => 'Kabel terasa tidak masuk penuh atau harus ditekan agar mengisi daya.'],
                            ['cause_name' => 'Sub-board konektor pengisian aus atau korosi', 'probability' => 35, 'description' => 'Pin konektor longgar atau terkena lembap.'],
                        ],
                    ],
                    [
                        'slug' => 'baterai-menggembung-berbahaya',
                        'name' => 'Baterai Menggembung (Perlu Penanganan Segera)',
                        'summary' => 'Gas menumpuk di dalam kemasan baterai dan mendorong penutup belakang atau layar. Hentikan pengisian daya dan segera ganti baterai dengan hati-hati atau kunjungi service center.',
                        'severity' => 'high',
                        'estimated_minutes' => 45,
                        'estimated_cost_min' => 200000,
                        'estimated_cost_max' => 750000,
                        'repairability_score' => 5.0,
                        'affected_component' => 'Baterai & Casing',
                        'guide_slugs' => ['ganti-baterai-iphone-13', 'ganti-baterai-realme-3'],
                        'causes' => [
                            ['cause_name' => 'Kerusakan sel baterai hingga memicu gas', 'probability' => 95, 'description' => 'Berisiko menekan layar hingga retak dan berpotensi terbakar jika tertusuk.'],
                        ],
                    ],
                ],
                'questions' => [
                    [
                        'order_index' => 1,
                        'question_type' => 'single_choice',
                        'question_text' => 'Apakah bodi belakang atau layar handphone tampak sedikit terangkat atau terasa empuk saat ditekan?',
                        'options' => [
                            ['label' => 'Ya, casing atau layar terlihat agak terangkat', 'value' => 'swollen_yes', 'weight' => ['baterai-menggembung-berbahaya' => 8]],
                            ['label' => 'Tidak, bentuk fisik masih rata normal', 'value' => 'swollen_no', 'weight' => ['sel-baterai-menurun' => 1]],
                        ],
                    ],
                    [
                        'order_index' => 2,
                        'question_type' => 'single_choice',
                        'question_text' => 'Saat kabel pengisi daya dicolokkan, apakah pengisian sering putus-nyambung atau harus digoyang dulu?',
                        'options' => [
                            ['label' => 'Ya, harus digoyang atau kabel terasa longgar', 'value' => 'port_loose', 'weight' => ['gangguan-port-atau-kabel' => 5]],
                            ['label' => 'Tidak, kabel masuk mantap dan pengisian stabil', 'value' => 'port_ok', 'weight' => ['sel-baterai-menurun' => 2]],
                        ],
                    ],
                    [
                        'order_index' => 3,
                        'question_type' => 'single_choice',
                        'question_text' => 'Apakah handphone sering mati mendadak padahal indikator baterai masih menunjukkan 15% - 30%?',
                        'options' => [
                            ['label' => 'Ya, sering langsung mati sebelum 10%', 'value' => 'sudden_off', 'weight' => ['sel-baterai-menurun' => 5]],
                            ['label' => 'Tidak, hanya persentase baterai terasa cepat berkurang', 'value' => 'fast_drain', 'weight' => ['sel-baterai-menurun' => 3]],
                            ['label' => 'Tidak, baterai normal jika sudah terisi penuh', 'value' => 'drain_ok', 'weight' => ['gangguan-port-atau-kabel' => 2]],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'diagnosa-layar-tablet',
                'device_category_id' => $tablet->id,
                'device_id' => null,
                'problem_id' => $problems['tablet-layar-berkedip-ghost-touch'],
                'name' => 'Diagnosa Layar Tablet Berkedip atau Ghost Touch',
                'description' => 'Menentukan apakah gangguan sentuhan berasal dari pelindung layar, bug sistem, atau kerusakan panel digitizer.',
                'status' => 'published',
                'results' => [
                    [
                        'slug' => 'gangguan-aksesoris-atau-software',
                        'name' => 'Gangguan Pelindung Layar, Charger, atau Software',
                        'summary' => 'Ghost touch ringan sering dipicu oleh charger non-original dengan arus tidak stabil atau tempered glass yang retak halus.',
                        'severity' => 'low',
                        'estimated_minutes' => 15,
                        'estimated_cost_min' => 0,
                        'estimated_cost_max' => 150000,
                        'repairability_score' => 9.5,
                        'affected_component' => 'Pelindung Layar / Adaptor Daya',
                        'guide_slugs' => [],
                        'causes' => [
                            ['cause_name' => 'Interferensi listrik dari charger berkualitas rendah', 'probability' => 60, 'description' => 'Menyebabkan sentuhan acak hanya ketika tablet sedang diisi daya.'],
                            ['cause_name' => 'Pelindung layar terangkat atau kotor', 'probability' => 40, 'description' => 'Debu atau retakan di tempered glass memicu deteksi sentuhan palsu.'],
                        ],
                    ],
                    [
                        'slug' => 'kerusakan-panel-digitizer-tablet',
                        'name' => 'Kerusakan Panel Layar atau Digitizer Sentuh',
                        'summary' => 'Panel layar mengalami kerusakan fisik, konektor fleksibel kendur akibat benturan, atau degradasi digitizer sehingga perlu penggantian modul layar.',
                        'severity' => 'high',
                        'estimated_minutes' => 90,
                        'estimated_cost_min' => 950000,
                        'estimated_cost_max' => 3200000,
                        'repairability_score' => 4.0,
                        'affected_component' => 'Display & Digitizer Assembly',
                        'guide_slugs' => ['ganti-layar-ipad-air-5'],
                        'causes' => [
                            ['cause_name' => 'Kerusakan modul digitizer atau fleksibel layar', 'probability' => 85, 'description' => 'Umumnya terjadi setelah tablet terjatuh, tertekan di dalam tas, atau terkena cairan.'],
                        ],
                    ],
                ],
                'questions' => [
                    [
                        'order_index' => 1,
                        'question_type' => 'yes_no',
                        'question_text' => 'Apakah gejala sentuhan bergerak sendiri hanya muncul saat tablet terhubung ke charger?',
                        'options' => [
                            ['label' => 'Ya, hilang saat charger dicabut', 'value' => 'only_charging', 'weight' => ['gangguan-aksesoris-atau-software' => 5]],
                            ['label' => 'Tidak, tetap terjadi walau tidak dicas', 'value' => 'always', 'weight' => ['kerusakan-panel-digitizer-tablet' => 3]],
                        ],
                    ],
                    [
                        'order_index' => 2,
                        'question_type' => 'single_choice',
                        'question_text' => 'Apakah ada retakan, bercak warna, atau garis vertikal/horizontal pada layar tablet?',
                        'options' => [
                            ['label' => 'Ya, ada retak atau garis pada tampilan', 'value' => 'visual_defect', 'weight' => ['kerusakan-panel-digitizer-tablet' => 6]],
                            ['label' => 'Tidak ada cacat visual sama sekali', 'value' => 'no_defect', 'weight' => ['gangguan-aksesoris-atau-software' => 2]],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'diagnosa-laptop-overheating',
                'device_category_id' => $laptop->id,
                'device_id' => null,
                'problem_id' => $problems['laptop-overheating-kipas-berisik'],
                'name' => 'Diagnosa Laptop Cepat Panas (Overheating) & Kipas Berisik',
                'description' => 'Mengecek penyebab suhu laptop tinggi agar tahu apakah cukup dibersihkan debunya, perlu ganti pasta termal, atau ganti kipas.',
                'status' => 'published',
                'results' => [
                    [
                        'slug' => 'debu-kipas-dan-pasta-termal-kering',
                        'name' => 'Debu Menumpuk di Heatsink & Pasta Termal Mengering',
                        'summary' => 'Aliran udara pembuangan tersumbat debu dan pasta penghantar panas antara prosesor dengan tembaga pendingin sudah mengeras.',
                        'severity' => 'medium',
                        'estimated_minutes' => 45,
                        'estimated_cost_min' => 75000,
                        'estimated_cost_max' => 250000,
                        'repairability_score' => 9.0,
                        'affected_component' => 'Sistem Pendingin & Pasta Termal',
                        'guide_slugs' => ['bersihkan-kipas-ganti-pasta-termal-vivobook-14'],
                        'causes' => [
                            ['cause_name' => 'Penumpukan debu pada sirip pembuangan heatsink', 'probability' => 60, 'description' => 'Udara panas terperangkap di dalam casing sehingga kipas berputar maksimum terus-menerus.'],
                            ['cause_name' => 'Pasta termal pabrik sudah mengering (usia > 1,5 tahun)', 'probability' => 40, 'description' => 'Panas dari prosesor tidak berpindah optimal ke pipa tembaga.'],
                        ],
                    ],
                    [
                        'slug' => 'kerusakan-bearing-kipas-laptop',
                        'name' => 'Kerusakan Motor atau Bearing Kipas Laptop',
                        'summary' => 'Suara kipas berderit kasar atau tidak berputar sama sekali menandakan bantalan motor kipas aus dan modul kipas perlu diganti.',
                        'severity' => 'high',
                        'estimated_minutes' => 50,
                        'estimated_cost_min' => 180000,
                        'estimated_cost_max' => 550000,
                        'repairability_score' => 8.0,
                        'affected_component' => 'Modul Kipas Pendingin',
                        'guide_slugs' => ['bersihkan-kipas-ganti-pasta-termal-vivobook-14'],
                        'causes' => [
                            ['cause_name' => 'Bearing kipas aus atau macet', 'probability' => 90, 'description' => 'Menimbulkan bunyi bergetar/kasar dan gagal membuang panas dengan aman.'],
                        ],
                    ],
                ],
                'questions' => [
                    [
                        'order_index' => 1,
                        'question_type' => 'single_choice',
                        'question_text' => 'Bagaimana bunyi kipas laptop saat suhu mulai panas?',
                        'options' => [
                            ['label' => 'Berputar kencang dan berdesing (angin terasa lemah keluar dari ventilasi)', 'value' => 'loud_weak_air', 'weight' => ['debu-kipas-dan-pasta-termal-kering' => 5]],
                            ['label' => 'Berbunyi kasar/bergetar (kretek-kretek) atau kipas tidak terdengar berputar sama sekali', 'value' => 'grinding_or_dead', 'weight' => ['kerusakan-bearing-kipas-laptop' => 7]],
                        ],
                    ],
                    [
                        'order_index' => 2,
                        'question_type' => 'yes_no',
                        'question_text' => 'Apakah laptop sudah lebih dari 1,5 tahun tidak pernah dibersihkan bagian dalamnya?',
                        'options' => [
                            ['label' => 'Ya, belum pernah dibersihkan', 'value' => 'never_cleaned', 'weight' => ['debu-kipas-dan-pasta-termal-kering' => 4]],
                            ['label' => 'Tidak, baru dibersihkan dalam 6 bulan terakhir', 'value' => 'recently_cleaned', 'weight' => ['kerusakan-bearing-kipas-laptop' => 2]],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'diagnosa-pc-desktop-panas-no-display',
                'device_category_id' => $categories['pc'] ?? null,
                'device_id' => null,
                'problem_id' => $problems['pc-panas-atau-no-display'] ?? null,
                'name' => 'Diagnosa PC Desktop Panas Berlebih atau Tidak Tampil (No Display)',
                'description' => 'Memetakan apakah gangguan PC desktop berasal dari pasta termal CPU kering, kipas kotor, atau kontak RAM yang longgar.',
                'status' => 'published',
                'results' => [
                    [
                        'slug' => 'pasta-termal-pc-kering',
                        'name' => 'Pasta Termal CPU Mengering & Debu Heatsink Menumpuk',
                        'summary' => 'Suhu prosesor melonjak dan PC tiba-tiba mati atau melambat saat beban berat karena perpindahan panas ke cooler terhambat.',
                        'severity' => 'low',
                        'estimated_minutes' => 35,
                        'estimated_cost_min' => 35000,
                        'estimated_cost_max' => 120000,
                        'repairability_score' => 9.2,
                        'affected_component' => 'CPU Heatsink & Pasta Termal',
                        'guide_slugs' => ['ganti-pasta-termal-pc-desktop-msi'],
                        'causes' => [
                            ['cause_name' => 'Pasta termal prosesor mengeras', 'probability' => 70, 'description' => 'Pasta termal di atas 2 tahun kehilangan daya hantar panas.'],
                            ['cause_name' => 'Sirip heatsink dan filter debu tersumbat', 'probability' => 30, 'description' => 'Aliran udara dingin tidak mampu mendinginkan sirip aluminium.'],
                        ],
                    ],
                    [
                        'slug' => 'ram-atau-psu-pc-bermasalah',
                        'name' => 'Modul RAM Longgar atau Gangguan Jalur Daya PSU',
                        'summary' => 'Kipas menyala tetapi layar monitor tetap gelap sering disebabkan oksidasi pin RAM atau tegangan PSU tidak stabil.',
                        'severity' => 'medium',
                        'estimated_minutes' => 30,
                        'estimated_cost_min' => 0,
                        'estimated_cost_max' => 750000,
                        'repairability_score' => 8.0,
                        'affected_component' => 'Slot RAM DIMM / Power Supply',
                        'guide_slugs' => ['ganti-pasta-termal-pc-desktop-msi'],
                        'causes' => [
                            ['cause_name' => 'Pin RAM kotor atau kurang rapat', 'probability' => 65, 'description' => 'Cabut dan pasang ulang keping RAM setelah mematikan PSU.'],
                            ['cause_name' => 'Tegangan PSU drop saat start', 'probability' => 35, 'description' => 'Diperlukan pengujian menggunakan PSU pembanding.'],
                        ],
                    ],
                ],
                'questions' => [
                    [
                        'order_index' => 1,
                        'question_type' => 'single_choice',
                        'question_text' => 'Apakah layar monitor menampilkan gambar BIOS / Windows saat PC dinyalakan?',
                        'options' => [
                            ['label' => 'Ya tampil normal, tetapi suhu cepat panas atau mati saat gaming/kerja berat', 'value' => 'displays_but_hot', 'weight' => ['pasta-termal-pc-kering' => 3]],
                            ['label' => 'Tidak ada tampilan sama sekali (No Signal) meski kipas berputar', 'value' => 'no_display', 'weight' => ['ram-atau-psu-pc-bermasalah' => 3]],
                        ],
                    ],
                    [
                        'order_index' => 2,
                        'question_type' => 'single_choice',
                        'question_text' => 'Kapan terakhir kali bagian dalam casing PC dibersihkan dan pasta termal CPU diganti?',
                        'options' => [
                            ['label' => 'Lebih dari 1,5 tahun atau belum pernah sama sekali', 'value' => 'never_cleaned', 'weight' => ['pasta-termal-pc-kering' => 2]],
                            ['label' => 'Baru dirawat dalam 6 bulan terakhir', 'value' => 'recently_serviced', 'weight' => ['ram-atau-psu-pc-bermasalah' => 2]],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'diagnosa-baterai-macbook-service',
                'device_category_id' => $categories['mac'] ?? null,
                'device_id' => null,
                'problem_id' => $problems['mac-baterai-service-recommended'] ?? null,
                'name' => 'Diagnosa Kesehatan Baterai MacBook (Service Recommended)',
                'description' => 'Memeriksa apakah status baterai MacBook cukup diganti sel baterainya atau memerlukan pemeriksaan papan daya di teknisi resmi.',
                'status' => 'published',
                'results' => [
                    [
                        'slug' => 'degradasi-baterai-macbook',
                        'name' => 'Penurunan Kapasitas Alami Sel Baterai MacBook',
                        'summary' => 'Siklus pengisian tinggi membuat kapasitas maksimum turun di bawah 80% dan muncul notifikasi Service Recommended.',
                        'severity' => 'medium',
                        'estimated_minutes' => 60,
                        'estimated_cost_min' => 750000,
                        'estimated_cost_max' => 1650000,
                        'repairability_score' => 7.5,
                        'affected_component' => 'Baterai Internal MacBook',
                        'guide_slugs' => ['ganti-baterai-macbook-air-m1'],
                        'causes' => [
                            ['cause_name' => 'Cycle count melampaui 800-1000 siklus', 'probability' => 85, 'description' => 'Penggantian baterai memakai strip perekat tarik memulihkan durasi pakai.'],
                            ['cause_name' => 'Kalibrasi manajemen daya baterai menyimpang', 'probability' => 15, 'description' => 'Daya drop tiba-tiba pada persentase rendah.'],
                        ],
                    ],
                    [
                        'slug' => 'baterai-macbook-kembung-bahaya',
                        'name' => 'Indikasi Baterai MacBook Menggembung (Wajib Teknisi)',
                        'summary' => 'Trackpad sulit diklik atau casing bawah tidak rata menandakan pembengkakan sel baterai Li-Polymer.',
                        'severity' => 'high',
                        'estimated_minutes' => 90,
                        'estimated_cost_min' => 1200000,
                        'estimated_cost_max' => 2500000,
                        'repairability_score' => 3.0,
                        'affected_component' => 'Baterai & Top Case',
                        'guide_slugs' => [],
                        'causes' => [
                            ['cause_name' => 'Pembengkakan gas sel Li-Polymer', 'probability' => 95, 'description' => 'Hentikan pemakaian dan bawa ke Apple Authorized Service Provider terdekat.'],
                        ],
                    ],
                ],
                'questions' => [
                    [
                        'order_index' => 1,
                        'question_type' => 'single_choice',
                        'question_text' => 'Apakah trackpad MacBook terasa keras/tidak bisa diklik atau bodi bawah terasa goyang di meja datar?',
                        'options' => [
                            ['label' => 'Ya, trackpad mulai terangkat atau bodi tidak rata', 'value' => 'swollen_mac', 'weight' => ['baterai-macbook-kembung-bahaya' => 5]],
                            ['label' => 'Tidak, bodi dan trackpad masih datar normal', 'value' => 'flat_mac', 'weight' => ['degradasi-baterai-macbook' => 2]],
                        ],
                    ],
                    [
                        'order_index' => 2,
                        'question_type' => 'single_choice',
                        'question_text' => 'Bagaimana kondisi baterai saat diperiksa di Pengaturan Sistem > Baterai?',
                        'options' => [
                            ['label' => 'Kapasitas maksimum di bawah 80% atau tertulis Service Recommended', 'value' => 'service_rec', 'weight' => ['degradasi-baterai-macbook' => 3]],
                            ['label' => 'Daya cepat drop drastis dan mesin hangat terus-menerus', 'value' => 'rapid_drop', 'weight' => ['degradasi-baterai-macbook' => 2, 'baterai-macbook-kembung-bahaya' => 1]],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'diagnosa-konsol-panas-kipas-bising',
                'device_category_id' => $categories['console'] ?? null,
                'device_id' => null,
                'problem_id' => $problems['console-overheat-atau-drift'] ?? null,
                'name' => 'Diagnosa Konsol Game Overheat, Kipas Bising, atau Stik Drift',
                'description' => 'Membedakan apakah konsol cukup dibersihkan debu ventilasinya atau membutuhkan penggantian modul analog / servis teknisi.',
                'status' => 'published',
                'results' => [
                    [
                        'slug' => 'debu-ventilasi-konsol',
                        'name' => 'Penumpukan Debu pada Kipas & Lubang Dust Catcher Konsol',
                        'summary' => 'Aliran udara tersumbat debu membuat kipas berputar maksimal dan memicu peringatan suhu tinggi saat bermain.',
                        'severity' => 'low',
                        'estimated_minutes' => 30,
                        'estimated_cost_min' => 0,
                        'estimated_cost_max' => 100000,
                        'repairability_score' => 8.5,
                        'affected_component' => 'Kipas Pendingin Konsol',
                        'guide_slugs' => ['bersihkan-debu-kipas-playstation-5'],
                        'causes' => [
                            ['cause_name' => 'Debu menyumbat kisi kipas & heatsink', 'probability' => 85, 'description' => 'Pembersihan berkala lewat pelat samping menurunkan suhu secara drastis.'],
                            ['cause_name' => 'Sirkulasi ruang rak konsol terlalu sempit', 'probability' => 15, 'description' => 'Udara panas kembali terhisap ke dalam mesin.'],
                        ],
                    ],
                    [
                        'slug' => 'servis-liquid-metal-atau-hardware-konsol',
                        'name' => 'Perlu Pemeriksaan Liquid Metal / Board Daya oleh Teknisi',
                        'summary' => 'Konsol mati total mendadak setelah 5 menit meski kipas bersih menandakan dry-spot liquid metal atau gangguan PSU internal.',
                        'severity' => 'high',
                        'estimated_minutes' => 120,
                        'estimated_cost_min' => 450000,
                        'estimated_cost_max' => 1500000,
                        'repairability_score' => 3.5,
                        'affected_component' => 'APU Thermal Interface / PSU',
                        'guide_slugs' => [],
                        'causes' => [
                            ['cause_name' => 'Dry-spot liquid metal APU atau gangguan PSU', 'probability' => 90, 'description' => 'Penanganan liquid metal membutuhkan peralatan presisi teknisi.'],
                        ],
                    ],
                ],
                'questions' => [
                    [
                        'order_index' => 1,
                        'question_type' => 'single_choice',
                        'question_text' => 'Gejala apa yang paling dominan saat konsol dimainkan?',
                        'options' => [
                            ['label' => 'Suara kipas sangat keras dan muncul peringatan terlalu panas setelah bermain agak lama', 'value' => 'loud_fan_hot', 'weight' => ['debu-ventilasi-konsol' => 3]],
                            ['label' => 'Konsol langsung mati total seketika tanpa peringatan meski baru dinyalakan 5 menit', 'value' => 'instant_shutdown', 'weight' => ['servis-liquid-metal-atau-hardware-konsol' => 4]],
                        ],
                    ],
                    [
                        'order_index' => 2,
                        'question_type' => 'single_choice',
                        'question_text' => 'Apakah ventilasi samping/belakang konsol sudah dibersihkan dari debu dalam 1 tahun terakhir?',
                        'options' => [
                            ['label' => 'Belum pernah dibersihkan dan terlihat debu di lubang udara', 'value' => 'dusty', 'weight' => ['debu-ventilasi-konsol' => 3]],
                            ['label' => 'Sudah dibersihkan bersih namun tetap mati mendadak', 'value' => 'clean_still_shuts', 'weight' => ['servis-liquid-metal-atau-hardware-konsol' => 3]],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($flows as $flowData) {
            $resultsData = $flowData['results'];
            $questionsData = $flowData['questions'];
            unset($flowData['results'], $flowData['questions']);

            $flow = TroubleshootingFlow::updateOrCreate(['slug' => $flowData['slug']], $flowData);

            // Reset hasil dan pertanyaan agar sinkron saat seeder dijalankan ulang
            $flow->questions()->delete();
            $flow->results()->delete();

            foreach ($resultsData as $resData) {
                $causes = $resData['causes'] ?? [];
                $guideSlugs = $resData['guide_slugs'] ?? [];
                unset($resData['causes'], $resData['guide_slugs']);

                $result = $flow->results()->create($resData);

                foreach ($causes as $cause) {
                    $result->causes()->create($cause);
                }

                $syncGuides = [];
                foreach (array_values($guideSlugs) as $idx => $gSlug) {
                    if (isset($guides[$gSlug])) {
                        $syncGuides[$guides[$gSlug]] = ['priority' => $idx + 1];
                    }
                }
                $result->guides()->sync($syncGuides);
            }

            foreach ($questionsData as $qData) {
                $options = $qData['options'] ?? [];
                unset($qData['options']);
                $qData['is_required'] = true;

                $question = $flow->questions()->create($qData);

                foreach ($options as $optData) {
                    $question->options()->create($optData);
                }
            }
        }
    }
}
