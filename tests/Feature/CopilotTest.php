<?php

namespace Tests\Feature;

use App\Models\Experiment;
use App\Models\Location;
use App\Models\Plant;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class CopilotTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Plant $plant;
    protected Location $location;
    protected Experiment $experiment;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('services.gemini.enabled', true);
        
        $this->user = User::factory()->create();
        $this->location = Location::create([
            'name' => 'Demo Chamber',
            'latitude' => 10.0,
            'longitude' => 20.0,
        ]);
        
        $this->plant = Plant::create([
            'species' => 'Arabidopsis thaliana',
            'condition' => 'good',
            'location_id' => $this->location->id,
        ]);

        $this->experiment = Experiment::create([
            'name' => 'Copilot Test Trial',
            'location_id' => $this->location->id,
            'stimuli' => ['panas'],
            'start_time' => now()->subHour()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'status' => 'running',
        ]);
        $this->experiment->plants()->sync([$this->plant->id => ['channel' => 1]]);

        // Create sample sensor logs
        SensorLog::create([
            'logged_at' => now()->subMinutes(30)->format('Y-m-d H:i:s'),
            'temperature' => 24.0,
            'humidity' => 50.0,
            'light_lux' => 500,
            'pir_status' => false,
            'ch1_val' => 2.0,
        ]);
    }

    public function test_guest_is_redirected_to_login_from_copilot(): void
    {
        // Chat endpoint redirected
        $response = $this->postJson(route('api.copilot.chat'), ['message' => 'Hello']);
        $response->assertStatus(401);

        // Report endpoint redirected
        $response = $this->get(route('experiments.ai-report', $this->experiment));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_receive_ai_chat_response(): void
    {
        // Configure fake Gemini API Key
        Config::set('services.gemini.key', 'fake-key-123');

        // Mock Gemini generateContent API response
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Hello researcher, your plant readings are fully normal.']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this->actingAs($this->user)->postJson(route('api.copilot.chat'), [
            'message' => 'Analyze my experiment.',
            'experiment_id' => $this->experiment->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Hello researcher, your plant readings are fully normal.'
        ]);
    }

    public function test_copilot_chat_validations(): void
    {
        // Message is required
        $response = $this->actingAs($this->user)->postJson(route('api.copilot.chat'), []);
        $response->assertStatus(422);

        // Invalid experiment_id returns 422
        $response = $this->actingAs($this->user)->postJson(route('api.copilot.chat'), [
            'message' => 'Hello',
            'experiment_id' => 99999
        ]);
        $response->assertStatus(422);
    }

    public function test_copilot_chat_returns_fallback_warning_when_key_is_missing(): void
    {
        // Unset key
        Config::set('services.gemini.key', '');

        $response = $this->actingAs($this->user)->postJson(route('api.copilot.chat'), [
            'message' => 'Hello',
        ]);

        $response->assertStatus(200);
        $response->assertSee('AI Copilot'); // fallback instruction message
    }

    public function test_disabled_copilot_does_not_contact_external_provider(): void
    {
        Config::set('services.gemini.enabled', false);
        Config::set('services.gemini.key', 'fake-key-123');
        Http::fake();
        $this->actingAs($this->user)->postJson(route('api.copilot.chat'), ['message' => 'Hello'])->assertOk();
        Http::assertNothingSent();
    }

    public function test_user_can_download_ai_report(): void
    {
        Config::set('services.gemini.key', 'fake-key-123');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => '# Scientific Summary\nExperimental summary report details.']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this->actingAs($this->user)->get(route('experiments.ai-report', $this->experiment));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="Experiment_' . $this->experiment->id . '_AI_Report.md"');
        $response->assertSee('# Scientific Summary');
    }
}
