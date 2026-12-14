<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Plant;
use App\Models\Experiment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_locations(): void
    {
        $response = $this->get(route('locations.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_location_list(): void
    {
        $location = Location::create([
            'name' => 'Demo Chamber A',
            'address' => 'Example Research Facility',
            'description' => 'Lab utama',
        ]);

        $response = $this->actingAs($this->user)->get(route('locations.index'));

        $response->assertStatus(200);
        $response->assertSee('Demo Chamber A');
    }

    public function test_user_can_store_new_location(): void
    {
        $data = [
            'name' => 'Demo Chamber B',
            'address' => 'Example Greenhouse',
            'description' => 'Suhu hangat',
        ];

        $response = $this->actingAs($this->user)->post(route('locations.store'), $data);

        $this->assertDatabaseHas('locations', [
            'name' => 'Demo Chamber B',
        ]);

        $response->assertRedirect(route('locations.index'));
    }

    public function test_user_can_view_single_location(): void
    {
        $location = Location::create([
            'name' => 'Demo Chamber A',
        ]);

        $response = $this->actingAs($this->user)->get(route('locations.show', $location));

        $response->assertStatus(200);
        $response->assertSee('Demo Chamber A');
    }

    public function test_user_can_update_location(): void
    {
        $location = Location::create([
            'name' => 'Lab Lama',
        ]);

        $data = [
            'name' => 'Lab Baru',
        ];

        $response = $this->actingAs($this->user)->put(route('locations.update', $location), $data);

        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'name' => 'Lab Baru',
        ]);

        $response->assertRedirect(route('locations.index'));
    }

    public function test_user_can_soft_delete_location(): void
    {
        $location = Location::create([
            'name' => 'Lab Hapus',
        ]);

        $response = $this->actingAs($this->user)->delete(route('locations.destroy', $location));

        $this->assertSoftDeleted('locations', [
            'id' => $location->id,
        ]);

        $response->assertRedirect(route('locations.index'));
    }

    public function test_user_can_restore_soft_deleted_location(): void
    {
        $location = Location::create([
            'name' => 'Lab Hapus',
        ]);
        $location->delete();

        $response = $this->actingAs($this->user)->post(route('locations.restore', $location->id));

        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'deleted_at' => null,
        ]);

        $response->assertRedirect(route('locations.index'));
    }

    public function test_user_can_force_delete_location(): void
    {
        $location = Location::create([
            'name' => 'Lab Hapus Permanen',
        ]);
        $location->delete();

        $response = $this->actingAs($this->user)->delete(route('locations.force-delete', $location->id));

        $this->assertDatabaseMissing('locations', [
            'id' => $location->id,
        ]);

        $response->assertRedirect(route('locations.index', ['status' => 'trash']));
    }

    public function test_plant_location_relationships(): void
    {
        $location1 = Location::create(['name' => 'Demo Chamber C']);
        $location2 = Location::create(['name' => 'Lab']);

        $plant = Plant::create([
            'species' => 'Tomato',
            'condition' => 'excellent',
            'location_id' => $location1->id,
        ]);

        $this->assertEquals($location1->id, $plant->location->id);
        $this->assertCount(1, $location1->plants);

        // Move plant between locations
        $plant->update(['location_id' => $location2->id]);

        $this->assertEquals($location2->id, $plant->fresh()->location->id);
        $this->assertCount(0, $location1->fresh()->plants);
        $this->assertCount(1, $location2->fresh()->plants);
    }

    public function test_experiment_requires_location(): void
    {
        $plant = Plant::create([
            'species' => 'Tomato',
            'condition' => 'excellent',
        ]);

        $data = [
            'name' => 'Bioelectric Study',
            'plant_id' => $plant->id,
            'stimuli' => ['panas'],
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addHour()->format('Y-m-d H:i:s'),
        ];

        // location_id is missing, should fail validation
        $response = $this->actingAs($this->user)->post(route('experiments.store'), $data);
        $response->assertSessionHasErrors(['location_id']);
    }

    public function test_deleting_location_sets_location_id_to_null_on_plants_and_experiments(): void
    {
        $location = Location::create(['name' => 'Demo Chamber C']);

        $plant = Plant::create([
            'species' => 'Tomato',
            'condition' => 'excellent',
            'location_id' => $location->id,
        ]);

        $experiment = Experiment::create([
            'name' => 'Bioelectric Study',
            'plant_id' => $plant->id,
            'location_id' => $location->id,
            'stimuli' => ['panas'],
            'start_time' => now(),
            'end_time' => now()->addHour(),
        ]);

        $this->assertEquals($location->id, $plant->location_id);
        $this->assertEquals($location->id, $experiment->location_id);

        // Force delete location so foreign keys set null trigger is fired
        $location->forceDelete();

        $this->assertNull($plant->fresh()->location_id);
        $this->assertNull($experiment->fresh()->location_id);
    }
}
