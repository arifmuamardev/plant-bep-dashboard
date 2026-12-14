<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\AlertRule;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Events\AlertTriggered;
use App\Services\AlertEngine;

class AlertRuleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private ?string $originalToken = null;
    private ?string $originalChatId = null;

    protected function setUp(): void
    {
        parent::setUp();

        // Backup and clear Telegram credentials to isolate tests
        $this->backupTelegramEnv();

        // Fake all HTTP calls by default
        \Illuminate\Support\Facades\Http::fake();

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

    protected function backupTelegramEnv(): void
    {
        $this->originalToken = $_ENV['TELEGRAM_BOT_TOKEN'] ?? $_SERVER['TELEGRAM_BOT_TOKEN'] ?? getenv('TELEGRAM_BOT_TOKEN') ?: null;
        $this->originalChatId = $_ENV['TELEGRAM_CHAT_ID'] ?? $_SERVER['TELEGRAM_CHAT_ID'] ?? getenv('TELEGRAM_CHAT_ID') ?: null;

        unset($_ENV['TELEGRAM_BOT_TOKEN'], $_SERVER['TELEGRAM_BOT_TOKEN']);
        unset($_ENV['TELEGRAM_CHAT_ID'], $_SERVER['TELEGRAM_CHAT_ID']);
        putenv('TELEGRAM_BOT_TOKEN');
        putenv('TELEGRAM_CHAT_ID');
    }

    protected function restoreTelegramEnv(): void
    {
        if ($this->originalToken !== null) {
            $_ENV['TELEGRAM_BOT_TOKEN'] = $this->originalToken;
            $_SERVER['TELEGRAM_BOT_TOKEN'] = $this->originalToken;
            putenv("TELEGRAM_BOT_TOKEN={$this->originalToken}");
        }
        if ($this->originalChatId !== null) {
            $_ENV['TELEGRAM_CHAT_ID'] = $this->originalChatId;
            $_SERVER['TELEGRAM_CHAT_ID'] = $this->originalChatId;
            putenv("TELEGRAM_CHAT_ID={$this->originalChatId}");
        }
    }

    protected function tearDown(): void
    {
        $this->restoreTelegramEnv();
        parent::tearDown();
    }

    public function test_guest_cannot_access_alert_rules(): void
    {
        $response = $this->get(route('management.alert-rules.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_alert_rules(): void
    {
        $response = $this->actingAs($this->user)->get(route('management.alert-rules.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_alert_rules(): void
    {
        $response = $this->actingAs($this->admin)->get(route('management.alert-rules.index'));
        $response->assertStatus(200);
        $response->assertSee(__('app.alert_rules.title'));
    }

    public function test_admin_can_create_alert_rule(): void
    {
        $data = [
            'name' => 'Suhu Sangat Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 38.5,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('management.alert-rules.store'), $data);

        $response->assertRedirect(route('management.alert-rules.index'));
        $this->assertDatabaseHas('alert_rules', [
            'name' => 'Suhu Sangat Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 38.5,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_edit_alert_rule(): void
    {
        $rule = AlertRule::create([
            'name' => 'Suhu Dingin',
            'sensor_type' => 'temperature',
            'operator' => '<',
            'threshold' => 15.0,
            'is_active' => true,
        ]);

        $data = [
            'name' => 'Suhu Amat Dingin',
            'sensor_type' => 'temperature',
            'operator' => '<',
            'threshold' => 10.0,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->put(route('management.alert-rules.update', $rule), $data);

        $response->assertRedirect(route('management.alert-rules.index'));
        $this->assertDatabaseHas('alert_rules', [
            'id' => $rule->id,
            'name' => 'Suhu Amat Dingin',
            'threshold' => 10.0,
        ]);
    }

    public function test_admin_can_toggle_alert_rule(): void
    {
        $rule = AlertRule::create([
            'name' => 'Suhu Dingin',
            'sensor_type' => 'temperature',
            'operator' => '<',
            'threshold' => 15.0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->post(route('management.alert-rules.toggle', $rule->id));

        $response->assertRedirect(route('management.alert-rules.index'));
        $this->assertDatabaseHas('alert_rules', [
            'id' => $rule->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_alert_rule(): void
    {
        $rule = AlertRule::create([
            'name' => 'Suhu Dingin',
            'sensor_type' => 'temperature',
            'operator' => '<',
            'threshold' => 15.0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('management.alert-rules.destroy', $rule));

        $response->assertRedirect(route('management.alert-rules.index'));
        $this->assertDatabaseMissing('alert_rules', [
            'id' => $rule->id,
        ]);
    }

    public function test_alert_engine_creates_alert_when_threshold_crossed(): void
    {
        Event::fake();

        // Create a rule
        $rule = AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => true,
        ]);

        // Seed some initial state for Cache so it doesn't just initialize to current latest
        Cache::put('last_checked_sensor_log_id', 0);

        // Create log that triggers alert
        $log = SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        $triggered = AlertEngine::checkNewLogs();

        $this->assertEquals(1, $triggered);
        $this->assertDatabaseHas('alerts', [
            'alert_rule_id' => $rule->id,
            'sensor_log_id' => $log->id,
            'triggered_value' => 32.5,
            'is_read' => false,
        ]);

        Event::assertDispatched(AlertTriggered::class);
    }

    public function test_alert_engine_ignores_disabled_rule(): void
    {
        Event::fake();

        // Create a rule (disabled)
        $rule = AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => false,
        ]);

        Cache::put('last_checked_sensor_log_id', 0);

        // Create log that would trigger it if enabled
        $log = SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        $triggered = AlertEngine::checkNewLogs();

        $this->assertEquals(0, $triggered);
        $this->assertDatabaseMissing('alerts', [
            'alert_rule_id' => $rule->id,
        ]);

        Event::assertNotDispatched(AlertTriggered::class);
    }

    public function test_user_can_access_alerts_history(): void
    {
        $response = $this->actingAs($this->user)->get(route('alerts.index'));
        $response->assertStatus(200);
        $response->assertSee(__('app.alerts.title'));
    }

    public function test_user_can_mark_alert_as_read(): void
    {
        $rule = AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => true,
        ]);

        $log = SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        $alert = Alert::create([
            'alert_rule_id' => $rule->id,
            'sensor_log_id' => $log->id,
            'message' => 'Suhu tinggi',
            'triggered_value' => 32.5,
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->user)->post(route('alerts.mark-read', $alert));

        $this->assertDatabaseHas('alerts', [
            'id' => $alert->id,
            'is_read' => true,
        ]);
    }

    public function test_user_can_mark_all_alerts_as_read(): void
    {
        $rule = AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => true,
        ]);

        $log = SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        Alert::create([
            'alert_rule_id' => $rule->id,
            'sensor_log_id' => $log->id,
            'message' => 'Suhu tinggi 1',
            'triggered_value' => 32.5,
            'is_read' => false,
        ]);

        Alert::create([
            'alert_rule_id' => $rule->id,
            'sensor_log_id' => $log->id,
            'message' => 'Suhu tinggi 2',
            'triggered_value' => 33.0,
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->user)->post(route('alerts.mark-all-read'));

        $this->assertEquals(0, Alert::unread()->count());
    }

    public function test_user_can_delete_alert(): void
    {
        $rule = AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => true,
        ]);

        $log = SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        $alert = Alert::create([
            'alert_rule_id' => $rule->id,
            'sensor_log_id' => $log->id,
            'message' => 'Suhu tinggi',
            'triggered_value' => 32.5,
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->user)->delete(route('alerts.destroy', $alert));

        $this->assertDatabaseMissing('alerts', [
            'id' => $alert->id,
        ]);
    }

    public function test_alert_engine_sends_telegram_when_configured(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            'api.telegram.org/*' => \Illuminate\Support\Facades\Http::response(['ok' => true], 200)
        ]);

        // Put fake credentials in config/env temporarily for testing
        $_ENV['TELEGRAM_BOT_TOKEN'] = 'fake_token';
        $_SERVER['TELEGRAM_BOT_TOKEN'] = 'fake_token';
        putenv('TELEGRAM_BOT_TOKEN=fake_token');

        $_ENV['TELEGRAM_CHAT_ID'] = '12345678';
        $_SERVER['TELEGRAM_CHAT_ID'] = '12345678';
        putenv('TELEGRAM_CHAT_ID=12345678');

        // Create a rule
        AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => true,
        ]);

        Cache::put('last_checked_sensor_log_id', 0);

        SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        AlertEngine::checkNewLogs();

        \Illuminate\Support\Facades\Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.telegram.org/botfake_token/sendMessage') &&
                   $request['chat_id'] === '12345678' &&
                   str_contains($request['text'], 'Suhu terdeteksi 32.5°C > batas 30.0°C');
        });

        // Clean up environment variables
        unset($_ENV['TELEGRAM_BOT_TOKEN'], $_SERVER['TELEGRAM_BOT_TOKEN']);
        unset($_ENV['TELEGRAM_CHAT_ID'], $_SERVER['TELEGRAM_CHAT_ID']);
        putenv('TELEGRAM_BOT_TOKEN');
        putenv('TELEGRAM_CHAT_ID');
    }

    public function test_alert_engine_skips_telegram_when_not_configured(): void
    {
        \Illuminate\Support\Facades\Http::fake();

        // Clear environment variables
        unset($_ENV['TELEGRAM_BOT_TOKEN'], $_SERVER['TELEGRAM_BOT_TOKEN']);
        unset($_ENV['TELEGRAM_CHAT_ID'], $_SERVER['TELEGRAM_CHAT_ID']);
        putenv('TELEGRAM_BOT_TOKEN');
        putenv('TELEGRAM_CHAT_ID');

        AlertRule::create([
            'name' => 'Suhu Panas',
            'sensor_type' => 'temperature',
            'operator' => '>',
            'threshold' => 30.0,
            'is_active' => true,
        ]);

        Cache::put('last_checked_sensor_log_id', 0);

        SensorLog::create([
            'temperature' => 32.5,
            'humidity' => 60.0,
            'light_lux' => 500.0,
            'pir_status' => false,
            'logged_at' => now(),
        ]);

        AlertEngine::checkNewLogs();

        \Illuminate\Support\Facades\Http::assertNothingSent();
    }
}
