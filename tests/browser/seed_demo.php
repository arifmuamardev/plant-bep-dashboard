<?php
// CI-only synthetic fixture. Never seed any existing or remote database.
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Experiment;
use App\Models\ExperimentEvent;
use App\Models\Location;
use App\Models\Plant;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

if (!app()->environment('testing') || config('database.default') !== 'pgsql'
    || config('database.connections.pgsql.host') !== '127.0.0.1'
    || DB::connection()->getDatabaseName() !== 'plant_bep_browser_ci'
    || getenv('BEP_BROWSER_FIXTURE') !== '1') {
    throw new RuntimeException('Refusing to seed outside the disposable browser CI database.');
}
if (User::exists() || Experiment::exists() || SensorLog::exists()) {
    throw new RuntimeException('Browser CI requires an empty database.');
}
$password = getenv('BEP_BROWSER_PASSWORD');
if (!$password || strlen($password) < 24 || count($argv) !== 2) {
    throw new RuntimeException('Missing ephemeral browser credentials or fixture path.');
}
Http::preventStrayRequests();
app()->make(Illuminate\Contracts\Console\Kernel::class)->call('db:seed', ['--force' => true]);
$admin = User::create([
    'name' => 'Demo Researcher',
    'email' => 'researcher@example.invalid',
    'password' => $password,
    'is_active' => true,
]);
$admin->assignRole('admin');
$chamber = Location::create(['name' => 'Synthetic Chamber A', 'description' => 'Demonstration only']);
$plant = Plant::create([
    'species' => 'Demo tomato',
    'age' => 3,
    'condition' => 'good',
    'location_id' => $chamber->id,
    'position' => 'Demo bench',
]);
$now = now()->startOfMinute();
$sessions = [];
for ($session = 0; $session < 2; $session++) {
    $start = $now->copy()->subMinutes(130 - 65 * $session);
    $end = $start->copy()->addMinutes(60);
    $exp = Experiment::create([
        'name' => 'Synthetic light session '.($session + 1),
        'location_id' => $chamber->id,
        'stimuli' => ['cahaya'],
        'start_time' => $start,
        'end_time' => $end,
        'status' => 'complete',
        'notes' => 'Synthetic demonstration; no biological measurements.',
    ]);
    $exp->plants()->attach($plant->id, ['channel' => 1]);
    foreach ([[15, 'on'], [45, 'off']] as [$minute, $state]) {
        ExperimentEvent::create([
            'experiment_id' => $exp->id,
            'event_time' => $start->copy()->addMinutes($minute),
            'event_type' => 'stimulus',
            'stimulus_type' => 'cahaya',
            'state' => $state,
            'note' => 'Synthetic light stimulus '.$state,
            'created_by' => $admin->id,
        ]);
    }
    for ($i = 0; $i < 60; $i++) {
        $lit = $i >= 15 && $i < 45;
        SensorLog::create([
            'logged_at' => $start->copy()->addMinutes($i),
            'created_at' => $now,
            'temperature' => round(23 + 0.45 * sin($i / 7) + ($lit ? 0.8 : 0) + 0.2 * $session, 2),
            'humidity' => round(64 + 1.8 * cos($i / 9) - ($lit ? 2 : 0), 2),
            'light_lux' => round(($lit ? 640 : 85) + 12 * sin($i / 4), 2),
            'pir_status' => $i % 17 === 0,
        ]);
    }
    $sessions[] = ['id' => $exp->id, 'name' => $exp->name];
}
if (SensorLog::count() !== 120 || ExperimentEvent::count() !== 4) {
    throw new RuntimeException('Synthetic fixture count mismatch.');
}
file_put_contents($argv[1], json_encode([
    'sessions' => $sessions,
    'sensor_records' => 120,
    'event_count' => 4,
    'biological_measurements' => 0,
], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
echo "Seeded 2 synthetic sessions, 120 environmental records and 4 stimulus events.\n";
