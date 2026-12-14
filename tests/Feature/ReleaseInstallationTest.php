<?php

namespace Tests\Feature;

use App\Models\Experiment;
use App\Models\Location;
use App\Models\Plant;
use App\Models\SensorLog;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReleaseInstallationTest extends TestCase
{
    use RefreshDatabase;

    public function test_release_installation_and_synthetic_data(): void
    {
        if (env('CI_EXPECT_PGSQL')) {
            $this->assertSame('pgsql', DB::connection()->getDriverName());
            $this->assertSame('plant_bep_ci', DB::connection()->getDatabaseName());
        }
        Http::preventStrayRequests();
        $this->seed();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->seed(DemoSeeder::class);
        $this->assertGreaterThan(0, Location::count());
        $this->assertGreaterThan(0, Plant::count());
        $this->assertGreaterThan(0, SensorLog::count());
        $this->assertDatabaseCount('users', 0);
        $this->get('/dashboard')->assertRedirect('/login');
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('admin');
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_interactive_administrator_provisioning(): void
    {
        Http::preventStrayRequests();
        $this->seed();
        $password = bin2hex(random_bytes(16));
        $this->assertDatabaseCount('users', 0);
        $this->artisan('bep:create-admin', ['--no-interaction' => true])
            ->expectsOutput('Run interactively; do not pass a password via command-line arguments.')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
        $this->artisan('bep:create-admin')
            ->expectsQuestion('Name', 'Synthetic Administrator')
            ->expectsQuestion('Email', 'administrator@example.invalid')
            ->expectsQuestion('Password (at least 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password . 'mismatch')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
        $this->artisan('bep:create-admin')
            ->expectsQuestion('Name', 'Synthetic Administrator')
            ->expectsQuestion('Email', 'administrator@example.invalid')
            ->expectsQuestion('Password (at least 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->expectsOutput('Administrator created.')
            ->assertExitCode(0);
        $user = User::where('email', 'administrator@example.invalid')->firstOrFail();
        $this->assertTrue($user->hasRole('admin'));
        $this->assertTrue((bool) $user->is_active);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertDatabaseCount('users', 1);
        $this->post('/login', ['email' => $user->email, 'password' => $password])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_postgres_evaluation_with_synthetic_records(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('PostgreSQL evaluation is exercised in the isolated PostgreSQL CI job.');
        }
        $this->assertSame('plant_bep_ci', DB::connection()->getDatabaseName());
        Http::preventStrayRequests();
        Storage::fake('local');
        $this->seed();
        $this->seed(DemoSeeder::class);
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('admin');
        $location = Location::firstOrFail();
        $plant = Plant::firstOrFail();
        $experiment = Experiment::create([
            'name' => 'Synthetic release verification',
            'location_id' => $location->id,
            'stimuli' => ['cahaya'],
            'start_time' => now()->subHours(3),
            'end_time' => now()->subMinutes(1),
            'status' => 'complete',
        ]);
        $experiment->plants()->attach($plant->id, ['channel' => 1]);
        $this->actingAs($user)->get('/experiments/'.$experiment->id)->assertOk();
        $this->artisan('app:evaluate-system', [
            '--repetitions' => 1,
            '--experiment-id' => $experiment->id,
            '--csv' => true,
            '--extract-datasets' => true,
        ])->assertExitCode(0);
        Storage::disk('local')->assertExists('evaluation/system_evaluation.csv');
        Storage::disk('local')->assertExists('evaluation/datasets/sensor_logs_evaluation_extract.csv');
    }
}
