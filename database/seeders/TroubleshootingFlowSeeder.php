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
