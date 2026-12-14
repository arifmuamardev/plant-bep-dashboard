<?php

namespace Tests\Feature;

use App\Models\Experiment;
use App\Models\ExperimentEvent;
use App\Models\Plant;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperimentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Plant $plant;
    private \App\Models\Location $location;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->location = \App\Models\Location::create([
            'name' => 'Demo Chamber A',
        ]);
        $this->plant = Plant::create([
            'species' => 'Tomato',
            'condition' => 'excellent',
            'location_id' => $this->location->id,
        ]);
    }

    public function test_guest_cannot_access_experiments(): void
    {
        $response = $this->get(route('experiments.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_experiment_list(): void
    {
        $experiment = Experiment::create([
            'name' => 'Bioelectric Stimulus Alpha',
            'plant_id' => $this->plant->id,
            'stimuli' => ['panas', 'cahaya'],
            'start_time' => now()->subHours(2),
            'end_time' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->user)->get(route('experiments.index'));

        $response->assertStatus(200);
        $response->assertSee('Bioelectric Stimulus Alpha');
    }

    public function test_user_can_store_new_experiment(): void
    {
        $data = [
            'name' => 'Heat Response Study',
            'plant_id' => $this->plant->id,
            'location_id' => $this->location->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'notes' => 'Observing root responses',
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.store'), $data);

        $this->assertDatabaseHas('experiments', [
            'name' => 'Heat Response Study',
        ]);

        $experiment = Experiment::where('name', 'Heat Response Study')->first();
        $this->assertNotNull($experiment);

        $this->assertDatabaseHas('experiment_plant', [
            'experiment_id' => $experiment->id,
            'plant_id' => $this->plant->id,
            'channel' => 1,
        ]);

        $response->assertRedirect(route('experiments.show', $experiment));
    }

    public function test_user_cannot_store_experiment_with_invalid_times(): void
    {
        $data = [
            'name' => 'Invalid Experiment',
            'plant_id' => $this->plant->id,
            'location_id' => $this->location->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->subHour()->format('Y-m-d H:i:s'), // end_time before start_time
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.store'), $data);
        $response->assertSessionHasErrors(['end_time']);
    }

    public function test_user_can_view_single_experiment_and_stats(): void
    {
        $experiment = Experiment::create([
            'name' => 'Single Experiment',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        // Create sensor logs inside experiment window
        SensorLog::create([
            'logged_at' => now()->subMinutes(10),
            'temperature' => 25.5,
            'humidity' => 60.0,
            'light_lux' => 500,
            'pir_status' => false,
        ]);

        $response = $this->actingAs($this->user)->get(route('experiments.show', $experiment));

        $response->assertStatus(200);
        $response->assertSee('Single Experiment');
        $response->assertSee('25.5');
        $response->assertSee('60.0');
    }

    public function test_user_can_update_experiment(): void
    {
        $experiment = Experiment::create([
            'name' => 'Original Name',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        $updateData = [
            'name' => 'Updated Name',
            'plant_id' => $this->plant->id,
            'location_id' => $this->location->id,
            'stimuli' => ['cahaya', 'panas'],
            'start_time' => now()->subMinutes(30)->format('Y-m-d H:i:s'),
            'end_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            'status' => 'running',
        ];

        $response = $this->actingAs($this->user)->put(route('experiments.update', $experiment), $updateData);

        $response->assertRedirect(route('experiments.show', $experiment));
        $this->assertDatabaseHas('experiments', [
            'id' => $experiment->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_user_can_delete_experiment(): void
    {
        $experiment = Experiment::create([
            'name' => 'To Delete',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        $response = $this->actingAs($this->user)->delete(route('experiments.destroy', $experiment));

        $response->assertRedirect(route('experiments.index'));
        $this->assertSoftDeleted($experiment);
    }

    public function test_user_can_export_experiment_json(): void
    {
        $experiment = Experiment::create([
            'name' => 'JSON Export Experiment',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        $response = $this->actingAs($this->user)->get(route('experiments.export.json', $experiment));

        $response->assertStatus(200);
        $response->assertJsonPath('experiment.name', 'JSON Export Experiment');
    }

    public function test_user_can_export_experiment_csv(): void
    {
        $experiment = Experiment::create([
            'name' => 'CSV Export Experiment',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        SensorLog::create([
            'logged_at' => now()->subMinutes(10),
            'temperature' => 25.5,
            'humidity' => 60.0,
            'light_lux' => 500,
            'pir_status' => false,
        ]);

        $response = $this->actingAs($this->user)->get(route('experiments.export.csv', $experiment));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('CSV Export Experiment', $response->streamedContent());
    }

    public function test_user_can_store_experiment_event(): void
    {
        $experiment = Experiment::create([
            'name' => 'Event Experiment',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        $eventData = [
            'event_time' => now()->format('Y-m-d H:i:s'),
            'event_type' => 'stimulus',
            'stimulus_type' => 'cahaya',
            'state' => 'on',
            'note' => 'Turned on light stimulus',
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.events.store', $experiment), $eventData);

        $response->assertRedirect();
        $this->assertDatabaseHas('experiment_events', [
            'experiment_id' => $experiment->id,
            'event_type' => 'stimulus',
            'stimulus_type' => 'cahaya',
            'state' => 'on',
        ]);
    }

    public function test_user_can_delete_experiment_event(): void
    {
        $experiment = Experiment::create([
            'name' => 'Event Experiment',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        $event = ExperimentEvent::create([
            'experiment_id' => $experiment->id,
            'event_time' => now()->subMinutes(5),
            'event_type' => 'note',
            'note' => 'Test event',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('experiments.events.destroy', [$experiment, $event]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('experiment_events', ['id' => $event->id]);
    }

    public function test_user_can_label_sensor_logs_with_stimulus_states(): void
    {
        $experiment = Experiment::create([
            'name' => 'Label Experiment',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya', 'panas'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);

        $log = SensorLog::create([
            'logged_at' => now()->subMinutes(10),
            'temperature' => 25.5,
            'humidity' => 60.0,
            'light_lux' => 500,
            'pir_status' => false,
        ]);

        $labelData = [
            'log_ids' => [$log->id],
            'stimulus_state' => [
                'cahaya' => 'on',
                'panas' => 'off',
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.label', $experiment), $labelData);

        $response->assertRedirect();
        $this->assertDatabaseHas('sensor_logs', [
            'id' => $log->id,
            'event' => 'Cahaya On, Panas Off',
        ]);
    }

    public function test_user_can_view_trashed_experiments(): void
    {
        $experiment = Experiment::create([
            'name' => 'To View Trash',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);
        $experiment->delete();

        $response = $this->actingAs($this->user)->get(route('experiments.index', ['status' => 'trash']));

        $response->assertStatus(200);
        $response->assertSee('To View Trash');
        $response->assertSee('Sampah Eksperimen');
    }

    public function test_user_can_restore_experiment(): void
    {
        $experiment = Experiment::create([
            'name' => 'To Restore',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);
        $experiment->delete();

        $response = $this->actingAs($this->user)->post(route('experiments.restore', $experiment->id));

        $response->assertRedirect(route('experiments.index'));
        $this->assertNotSoftDeleted($experiment);
    }

    public function test_user_can_force_delete_experiment(): void
    {
        $experiment = Experiment::create([
            'name' => 'To Force Delete',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subMinutes(30),
            'end_time' => now()->addMinutes(30),
        ]);
        $experiment->delete();

        $response = $this->actingAs($this->user)->delete(route('experiments.force-delete', $experiment->id));

        $response->assertRedirect(route('experiments.index', ['status' => 'trash']));
        $this->assertDatabaseMissing('experiments', ['id' => $experiment->id]);
    }

    // ── Auto-Labeling Tests ───────────────────────────────────────────────────

    public function test_new_sensor_log_is_auto_labeled_during_active_experiment(): void
    {
        $experiment = Experiment::create([
            'name' => 'Auto Label Test',
            'plant_id' => $this->plant->id,
            'stimuli' => ['panas', 'cahaya'],
            'start_time' => now()->subHours(2),
            'end_time' => now()->addHours(2),
        ]);

        // Add a stimulus event: Heat turned On 1 hour ago
        ExperimentEvent::create([
            'experiment_id' => $experiment->id,
            'event_time' => now()->subHour(),
            'event_type' => 'stimulus',
            'stimulus_type' => 'panas',
            'state' => 'on',
            'created_by' => $this->user->id,
        ]);

        // Create a sensor log that falls within the experiment (30 min ago)
        $log = SensorLog::create([
            'logged_at' => now()->subMinutes(30),
            'temperature' => 28.0,
            'humidity' => 55.0,
            'light_lux' => 300,
            'pir_status' => false,
        ]);

        // The log should be auto-labeled: Panas On (heat was turned on 1h ago), Cahaya Off (no light event)
        $this->assertEquals('Panas On, Cahaya Off', $log->event);
    }

    public function test_adding_experiment_event_retroactively_labels_existing_logs(): void
    {
        $experiment = Experiment::create([
            'name' => 'Retroactive Label Test',
            'plant_id' => $this->plant->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subHours(2),
            'end_time' => now()->addHours(2),
        ]);

        // Create a sensor log FIRST (no events exist yet, so label should be default)
        $log = SensorLog::create([
            'logged_at' => now()->subMinutes(30),
            'temperature' => 25.0,
            'humidity' => 60.0,
            'light_lux' => 400,
            'pir_status' => false,
        ]);

        // At creation, Cahaya Off is set because the experiment exists but no stimulus events yet
        $this->assertEquals('Cahaya Off', $log->fresh()->event);

        // Now add an event: Light turned On 1 hour ago (before the log's timestamp)
        ExperimentEvent::create([
            'experiment_id' => $experiment->id,
            'event_time' => now()->subHour(),
            'event_type' => 'stimulus',
            'stimulus_type' => 'cahaya',
            'state' => 'on',
            'created_by' => $this->user->id,
        ]);

        // The log should now be retroactively re-labeled
        $this->assertEquals('Cahaya On', $log->fresh()->event);
    }

    public function test_deleting_experiment_event_reverts_sensor_log_labels(): void
    {
        $experiment = Experiment::create([
            'name' => 'Delete Event Revert Test',
            'plant_id' => $this->plant->id,
            'stimuli' => ['panas'],
            'start_time' => now()->subHours(2),
            'end_time' => now()->addHours(2),
        ]);

        // Add an event: Heat On 1 hour ago
        $event = ExperimentEvent::create([
            'experiment_id' => $experiment->id,
            'event_time' => now()->subHour(),
            'event_type' => 'stimulus',
            'stimulus_type' => 'panas',
            'state' => 'on',
            'created_by' => $this->user->id,
        ]);

        // Create a log 30 min ago — should be labeled "Panas On"
        $log = SensorLog::create([
            'logged_at' => now()->subMinutes(30),
            'temperature' => 30.0,
            'humidity' => 50.0,
            'light_lux' => 200,
            'pir_status' => false,
        ]);

        $this->assertEquals('Panas On', $log->fresh()->event);

        // Delete the event — label should revert to "Panas Off"
        $event->delete();

        $this->assertEquals('Panas Off', $log->fresh()->event);
    }

    public function test_sensor_log_outside_experiment_gets_no_label(): void
    {
        Experiment::create([
            'name' => 'No Label Test',
            'plant_id' => $this->plant->id,
            'stimuli' => ['panas'],
            'start_time' => now()->subHours(5),
            'end_time' => now()->subHours(3),
        ]);

        // Create a log OUTSIDE the experiment's time window (1 hour ago)
        $log = SensorLog::create([
            'logged_at' => now()->subHour(),
            'temperature' => 22.0,
            'humidity' => 65.0,
            'light_lux' => 100,
            'pir_status' => false,
        ]);

        // No experiment covers this timestamp, so event should be null
        $this->assertNull($log->event);
    }

    public function test_experiment_can_have_multiple_plants(): void
    {
        $plant2 = Plant::create([
            'species' => 'Chili',
            'condition' => 'excellent',
            'location_id' => $this->location->id,
        ]);

        $data = [
            'name' => 'Multi-Plant Experiment',
            'location_id' => $this->location->id,
            'stimuli' => ['panas', 'cahaya'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'notes' => 'Testing multiple plants configuration',
            'plants' => [
                [
                    'plant_id' => $this->plant->id,
                    'channel' => 1,
                ],
                [
                    'plant_id' => $plant2->id,
                    'channel' => 2,
                ]
            ]
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.store'), $data);

        $experiment = Experiment::where('name', 'Multi-Plant Experiment')->first();
        $this->assertNotNull($experiment);
        $response->assertRedirect(route('experiments.show', $experiment));

        // Assert they are saved in pivot table
        $this->assertDatabaseHas('experiment_plant', [
            'experiment_id' => $experiment->id,
            'plant_id' => $this->plant->id,
            'channel' => 1,
        ]);

        $this->assertDatabaseHas('experiment_plant', [
            'experiment_id' => $experiment->id,
            'plant_id' => $plant2->id,
            'channel' => 2,
        ]);

        // Assert relationships
        $this->assertCount(2, $experiment->plants);
        $this->assertEquals(1, $experiment->plants->firstWhere('id', $this->plant->id)->pivot->channel);
        $this->assertEquals(2, $experiment->plants->firstWhere('id', $plant2->id)->pivot->channel);
    }

    public function test_experiment_validation_limits_and_uniqueness(): void
    {
        $plant2 = Plant::create([
            'species' => 'Chili',
            'condition' => 'excellent',
            'location_id' => $this->location->id,
        ]);

        // 1. Duplicate channels
        $dataDuplicateChannel = [
            'name' => 'Duplicate Channel Experiment',
            'location_id' => $this->location->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'plants' => [
                [
                    'plant_id' => $this->plant->id,
                    'channel' => 1,
                ],
                [
                    'plant_id' => $plant2->id,
                    'channel' => 1, // Same channel
                ]
            ]
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.store'), $dataDuplicateChannel);
        $response->assertSessionHasErrors(['plants']);

        // 2. Duplicate plants
        $dataDuplicatePlant = [
            'name' => 'Duplicate Plant Experiment',
            'location_id' => $this->location->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'plants' => [
                [
                    'plant_id' => $this->plant->id,
                    'channel' => 1,
                ],
                [
                    'plant_id' => $this->plant->id, // Same plant
                    'channel' => 2,
                ]
            ]
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.store'), $dataDuplicatePlant);
        $response->assertSessionHasErrors(['plants']);

        // 3. Exceed max 8 plants
        $plantsData = [];
        for ($i = 1; $i <= 9; $i++) {
            $p = Plant::create([
                'species' => "Plant $i",
                'condition' => 'excellent',
                'location_id' => $this->location->id,
            ]);
            $plantsData[] = [
                'plant_id' => $p->id,
                'channel' => $i,
            ];
        }

        $dataExceedPlants = [
            'name' => 'Exceed Plants Experiment',
            'location_id' => $this->location->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'plants' => $plantsData,
        ];

        $response = $this->actingAs($this->user)->post(route('experiments.store'), $dataExceedPlants);
        $response->assertSessionHasErrors(['plants']);
    }

    public function test_user_can_access_experiment_comparison(): void
    {
        // 1. Guest redirected to login
        $response = $this->get(route('experiments.compare'));
        $response->assertRedirect(route('login'));

        // 2. Authenticated user can view
        $response = $this->actingAs($this->user)->get(route('experiments.compare'));
        $response->assertStatus(200);
        $response->assertSee(__('app.experiments.compare_title'));
    }

    public function test_user_can_query_comparison_data_api(): void
    {
        // Freeze the clock so expected elapsed offsets are exact.
        $this->travelTo(now()->startOfMinute());

        // Create another plant for the second experiment
        $plant2 = Plant::create([
            'species' => 'Plantae Dos',
            'condition' => 'good',
            'location_id' => $this->location->id,
        ]);

        $exp1 = Experiment::create([
            'name' => 'Exp One',
            'location_id' => $this->location->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subHours(2)->format('Y-m-d H:i:s'),
            'end_time' => now()->subHours(1)->format('Y-m-d H:i:s'),
        ]);
        $exp1->plants()->sync([$this->plant->id => ['channel' => 1]]);

        $exp2 = Experiment::create([
            'name' => 'Exp Two',
            'location_id' => $this->location->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subHours(4)->format('Y-m-d H:i:s'),
            'end_time' => now()->subHours(3)->format('Y-m-d H:i:s'),
        ]);
        $exp2->plants()->sync([$plant2->id => ['channel' => 2]]);

        // Create a log in the first experiment's window
        $log1 = SensorLog::create([
            'logged_at' => now()->subHours(1)->subMinutes(30)->format('Y-m-d H:i:s'),
            'temperature' => 22.5,
            'humidity' => 52.0,
            'light_lux' => 600,
            'pir_status' => false,
            'ch1_val' => 2.0,
        ]);

        // Create a log in the second experiment's window
        $log2 = SensorLog::create([
            'logged_at' => now()->subHours(3)->subMinutes(30)->format('Y-m-d H:i:s'),
            'temperature' => 24.5,
            'humidity' => 54.0,
            'light_lux' => 700,
            'pir_status' => true,
            'ch2_val' => 3.0,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('api.experiments.compare-data', [
            'ids' => [$exp1->id, $exp2->id]
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'experiments' => [
                '*' => [
                    'id',
                    'name',
                    'duration_seconds',
                    'plant_species',
                    'logs' => [
                        '*' => [
                            'elapsed_seconds',
                            'temperature',
                            'humidity',
                            'light_lux',
                            'ch1_val',
                            'ch2_val',
                        ]
                    ]
                ]
            ]
        ]);
        $experiments = collect($response->json('experiments'))->keyBy('id');
        foreach ([$exp1, $exp2] as $experiment) {
            $row = $experiments->get($experiment->id);
            $this->assertSame(3600, $row['duration_seconds']);
            $this->assertCount(1, $row['logs']);
            $this->assertSame(1800, $row['logs'][0]['elapsed_seconds']);
        }
        $this->assertEquals(22.5, $experiments->get($exp1->id)['logs'][0]['temperature']);
        $this->assertEquals(24.5, $experiments->get($exp2->id)['logs'][0]['temperature']);
        $this->travelBack();
    }

    public function test_comparison_data_api_validations(): void
    {
        // 1. Missing ids returns 422
        $response = $this->actingAs($this->user)->getJson(route('api.experiments.compare-data'));
        $response->assertStatus(422);

        // 2. Invalid ids returns 422
        $response = $this->actingAs($this->user)->getJson(route('api.experiments.compare-data', [
            'ids' => [99999, 88888]
        ]));
        $response->assertStatus(422);
    }
}
