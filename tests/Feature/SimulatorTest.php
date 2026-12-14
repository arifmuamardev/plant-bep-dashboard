<?php

namespace Tests\Feature;

use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Event;
use App\Events\SensorDataUpdated;

class SimulatorTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles and permissions
        $manageUsers = Permission::create(['name' => 'manage users']);
        
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo($manageUsers);

        $userRole = Role::create(['name' => 'user']);

        // Create users
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->user = User::factory()->create();
        $this->user->assignRole('user');
    }

    public function test_guest_cannot_access_simulator(): void
    {
        $response = $this->get(route('management.simulator.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_simulator(): void
    {
        $response = $this->actingAs($this->user)->get(route('management.simulator.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_simulator(): void
    {
        $response = $this->actingAs($this->admin)->get(route('management.simulator.index'));
        $response->assertStatus(200);
        $response->assertSee('Sensor Simulator');
    }

    public function test_admin_can_broadcast_sensor_data(): void
    {
        Event::fake();

        $data = [
            'temperature' => 27.5,
            'humidity' => 65.4,
            'light_lux' => 450,
            'pir_status' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('management.simulator.broadcast'), $data);

        $response->assertRedirect(route('management.simulator.index'));
        
        $this->assertDatabaseHas('sensor_logs', [
            'temperature' => 27.5,
            'humidity' => 65.4,
            'light_lux' => 450.0,
            'pir_status' => true,
        ]);

        Event::assertDispatched(SensorDataUpdated::class);
    }

    public function test_admin_can_bulk_simulate_sensor_data(): void
    {
        $response = $this->actingAs($this->admin)->post(route('management.simulator.bulk'), [
            'count' => 10,
        ]);

        $response->assertRedirect(route('management.simulator.index'));
        
        $this->assertEquals(10, SensorLog::count());
    }
}
