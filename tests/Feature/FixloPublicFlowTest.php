<?php

namespace Tests\Feature;

use App\Models\TroubleshootingFlow;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixloPublicFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_seeded_gadget_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Handphone')->assertSee('Tablet')->assertSee('Laptop');
        $this->get('/devices')->assertOk()->assertSee('Handphone')->assertSee('Apple');
        $this->get('/devices/handphone')->assertOk()->assertSee('iPhone 13');
        $this->get('/devices/d/iphone-13')->assertOk()->assertSee('Skor Kemudahan Perbaikan');
        $this->get('/repair-guides')->assertOk()->assertSee('Cara Mengganti Baterai iPhone 13');
        $this->get('/repair-guides/ganti-baterai-iphone-13')->assertOk()->assertSee('Obeng Pentalobe P2');
        $this->get('/troubleshoot')->assertOk()->assertSee('Diagnosa Baterai');
        $this->get('/service-centers')
            ->assertOk()
            ->assertSee('Samsung Service Center')
            ->assertSee('id="service-center-map-shell"', false)
            ->assertSee('id="sc-map-markers-data"', false)
            ->assertSee('data-has-coords="1"', false)
            ->assertDontSee('leaflet');
        $this->get('/search?q=A2633')->assertOk()->assertSee('iPhone 13');
    }

    public function test_troubleshooting_flow_submission_progresses_to_diagnosis_result(): void
    {
        $this->seed(DatabaseSeeder::class);

        $flowPage = $this->get('/troubleshoot/f/diagnosa-baterai-handphone?restart=1');
        $flowPage->assertOk()->assertSee('Pertanyaan 1 dari 3');

        $flow = TroubleshootingFlow::where('slug', 'diagnosa-baterai-handphone')
            ->with('questions.options')
            ->firstOrFail();

        foreach ($flow->questions as $question) {
            $option = $question->options->first();
            $response = $this->post('/troubleshoot/f/diagnosa-baterai-handphone', [
                'action' => 'next',
                'question_id' => $question->id,
                'option_id' => $option->id,
            ]);
            $response->assertRedirect();
        }

        $result = $flow->results()->firstOrFail();
        $this->get('/troubleshoot/f/diagnosa-baterai-handphone/result/'.$result->id)
            ->assertOk()
            ->assertSee('Kemungkinan penyebab berdasarkan jawabanmu');
    }
}
