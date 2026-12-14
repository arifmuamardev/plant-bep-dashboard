<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_plant_management(): void
    {
        $response = $this->get(route('plants.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_plant_list(): void
    {
        $plant = Plant::create([
            'species' => 'Tomato',
            'condition' => 'excellent',
            'position' => 'Zone A',
        ]);

        $response = $this->actingAs($this->user)->get(route('plants.index'));

        $response->assertStatus(200);
        $response->assertSee('Tomato');
        $response->assertSee('Zone A');
    }

    public function test_user_can_view_create_plant_page(): void
    {
        $response = $this->actingAs($this->user)->get(route('plants.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Tanaman');
    }

    public function test_user_can_store_new_plant(): void
    {
        $plantData = [
            'species' => 'Chili',
            'age' => 12,
            'condition' => 'good',
            'electrode_position' => 'Leaf 1',
            'position' => 'Zone B',
        ];

        $response = $this->actingAs($this->user)->post(route('plants.store'), $plantData);

        $response->assertRedirect(route('plants.index'));
        $this->assertDatabaseHas('plants', [
            'species' => 'Chili',
            'condition' => 'good',
        ]);
    }

    public function test_user_cannot_store_plant_with_invalid_data(): void
    {
        $plantData = [
            'species' => '',
            'condition' => 'invalid-condition',
        ];

        $response = $this->actingAs($this->user)->post(route('plants.store'), $plantData);

        $response->assertSessionHasErrors(['species', 'condition']);
    }

    public function test_user_can_view_single_plant(): void
    {
        $plant = Plant::create([
            'species' => 'Lettuce',
            'condition' => 'fair',
        ]);

        $response = $this->actingAs($this->user)->get(route('plants.show', $plant));

        $response->assertStatus(200);
        $response->assertSee('Lettuce');
    }

    public function test_user_can_view_edit_plant_page(): void
    {
        $plant = Plant::create([
            'species' => 'Spinach',
            'condition' => 'poor',
        ]);

        $response = $this->actingAs($this->user)->get(route('plants.edit', $plant));

        $response->assertStatus(200);
        $response->assertSee('Spinach');
    }

    public function test_user_can_update_plant(): void
    {
        $plant = Plant::create([
            'species' => 'Spinach',
            'condition' => 'poor',
        ]);

        $updateData = [
            'species' => 'Spinach Updated',
            'condition' => 'excellent',
        ];

        $response = $this->actingAs($this->user)->put(route('plants.update', $plant), $updateData);

        $response->assertRedirect(route('plants.index'));
        $this->assertDatabaseHas('plants', [
            'id' => $plant->id,
            'species' => 'Spinach Updated',
            'condition' => 'excellent',
        ]);
    }

    public function test_user_can_delete_plant(): void
    {
        $plant = Plant::create([
            'species' => 'Bayam',
            'condition' => 'good',
        ]);

        $response = $this->actingAs($this->user)->delete(route('plants.destroy', $plant));

        $response->assertRedirect(route('plants.index'));
        $this->assertSoftDeleted($plant);
    }

    public function test_user_can_view_trashed_plants(): void
    {
        $plant = Plant::create([
            'species' => 'Bayam Trashed',
            'condition' => 'good',
        ]);
        $plant->delete();

        $response = $this->actingAs($this->user)->get(route('plants.index', ['status' => 'trash']));

        $response->assertStatus(200);
        $response->assertSee('Bayam Trashed');
        $response->assertSee('Sampah Tanaman');
    }

    public function test_user_can_restore_plant(): void
    {
        $plant = Plant::create([
            'species' => 'Bayam Trashed 2',
            'condition' => 'good',
        ]);
        $plant->delete();

        $response = $this->actingAs($this->user)->post(route('plants.restore', $plant->id));

        $response->assertRedirect(route('plants.index'));
        $this->assertNotSoftDeleted($plant);
    }

    public function test_user_can_force_delete_plant(): void
    {
        $plant = Plant::create([
            'species' => 'Bayam Permanent',
            'condition' => 'good',
        ]);
        $plant->delete();

        $response = $this->actingAs($this->user)->delete(route('plants.force-delete', $plant->id));

        $response->assertRedirect(route('plants.index', ['status' => 'trash']));
        $this->assertDatabaseMissing('plants', ['id' => $plant->id]);
    }

    public function test_plant_lifecycle_history_is_logged_automatically(): void
    {
        $loc1 = \App\Models\Location::create(['name' => 'Demo Chamber A']);
        
        $plant = Plant::create([
            'species' => 'Pilea',
            'condition' => 'excellent',
            'location_id' => $loc1->id,
        ]);

        $this->assertDatabaseHas('plant_history_logs', [
            'plant_id' => $plant->id,
            'event_type' => 'created',
            'new_value' => 'Demo Chamber A',
        ]);

        $loc2 = \App\Models\Location::create(['name' => 'Demo Chamber B']);
        
        $plant->update([
            'location_id' => $loc2->id,
        ]);

        $this->assertDatabaseHas('plant_history_logs', [
            'plant_id' => $plant->id,
            'event_type' => 'location_changed',
            'old_value' => 'Demo Chamber A',
            'new_value' => 'Demo Chamber B',
        ]);

        $plant->update([
            'condition' => 'poor',
        ]);

        $this->assertDatabaseHas('plant_history_logs', [
            'plant_id' => $plant->id,
            'event_type' => 'condition_changed',
            'old_value' => 'Sangat Baik (Excellent)',
            'new_value' => 'Buruk (Poor)',
        ]);

        $experimentData = [
            'name' => 'Circadian Rhythm Test',
            'location_id' => $loc2->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
            'plants' => [
                [
                    'plant_id' => $plant->id,
                    'channel' => 3,
                ]
            ]
        ];

        $this->actingAs($this->user)->post(route('experiments.store'), $experimentData);

        $experiment = \App\Models\Experiment::where('name', 'Circadian Rhythm Test')->first();
        $this->assertNotNull($experiment);

        $this->assertDatabaseHas('plant_history_logs', [
            'plant_id' => $plant->id,
            'event_type' => 'experiment_assigned',
            'new_value' => "Eksperimen ID: {$experiment->id}, CH3",
        ]);
    }
}
