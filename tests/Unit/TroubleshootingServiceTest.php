<?php

namespace Tests\Unit;

use App\Models\DeviceCategory;
use App\Models\Problem;
use App\Models\TroubleshootingFlow;
use App\Services\TroubleshootingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TroubleshootingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_weighted_answers_determine_expected_result_and_support_back_restart(): void
    {
        $category = DeviceCategory::create([
            'name' => 'Handphone',
            'slug' => 'handphone-test',
            'is_active' => true,
        ]);

        $problem = Problem::create([
            'device_category_id' => $category->id,
            'name' => 'Baterai cepat habis',
            'slug' => 'baterai-habis-test',
            'is_active' => true,
        ]);

        $flow = TroubleshootingFlow::create([
            'device_category_id' => $category->id,
            'problem_id' => $problem->id,
            'name' => 'Diagnosa Baterai',
            'slug' => 'diagnosa-baterai-test',
            'status' => 'published',
        ]);

        $resBattery = $flow->results()->create([
            'name' => 'Baterai Aus',
            'slug' => 'baterai-aus',
            'summary' => 'Sel baterai menurun.',
        ]);

        $resPort = $flow->results()->create([
            'name' => 'Port Kotor',
            'slug' => 'port-kotor',
            'summary' => 'Port charger kotor.',
        ]);

        $q1 = $flow->questions()->create([
            'question_text' => 'Apakah kabel charger longgar?',
            'question_type' => 'yes_no',
            'order_index' => 1,
            'is_required' => true,
        ]);
        $optQ1Yes = $q1->options()->create(['label' => 'Ya', 'value' => 'yes', 'weight' => ['port-kotor' => 6]]);
        $optQ1No = $q1->options()->create(['label' => 'Tidak', 'value' => 'no', 'weight' => ['baterai-aus' => 2]]);

        $q2 = $flow->questions()->create([
            'question_text' => 'Apakah HP mati mendadak di 20%?',
            'question_type' => 'yes_no',
            'order_index' => 2,
            'is_required' => true,
        ]);
        $optQ2Yes = $q2->options()->create(['label' => 'Ya', 'value' => 'yes', 'weight' => ['baterai-aus' => 5]]);

        $service = new TroubleshootingService;

        $first = $service->getCurrentQuestion($flow);
        $this->assertSame($q1->id, $first->id);

        $step1 = $service->submitAnswer($flow, $q1->id, $optQ1No->id);
        $this->assertFalse($step1['completed']);

        // Uji kembali ke pertanyaan sebelumnya
        $service->stepBack($flow);
        $this->assertSame($q1->id, $service->getCurrentQuestion($flow)->id);

        // Jawab mengarah ke port-kotor lalu selesaikan q2
        $service->submitAnswer($flow, $q1->id, $optQ1Yes->id);
        $step2 = $service->submitAnswer($flow, $q2->id, $optQ2Yes->id);

        $this->assertTrue($step2['completed']);
        $this->assertSame($resPort->id, $step2['result']->id);

        $service->restart($flow);
        $this->assertSame($q1->id, $service->getCurrentQuestion($flow)->id);
    }
}
