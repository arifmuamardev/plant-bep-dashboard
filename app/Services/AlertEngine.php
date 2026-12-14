<?php

namespace App\Services;

use App\Events\AlertTriggered;
use App\Models\Alert;
use App\Models\AlertRule;
use App\Models\SensorLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class AlertEngine
{
    /**
     * Check new sensor logs against active alert rules
     */
    public static function checkNewLogs(): int
    {
        $latestLog = SensorLog::getLatestReading();
        $lastId = Cache::get('last_checked_sensor_log_id');

        if ($lastId === null) {
            // First run: set to latest log ID to only check new ones going forward
            $lastId = $latestLog ? $latestLog->id : 0;
            Cache::put('last_checked_sensor_log_id', $lastId);
            return 0;
        }

        $newLogs = SensorLog::where('id', '>', $lastId)->orderBy('id', 'asc')->get();

        if ($newLogs->isEmpty()) {
            return 0;
        }

        $rules = AlertRule::where('is_active', true)->get();
        $triggeredCount = 0;

        foreach ($newLogs as $log) {
            foreach ($rules as $rule) {
                if ($rule->isTriggeredBy($log)) {
                    // Create alert description
                    $sensorName = match ($rule->sensor_type) {
                        'temperature' => 'Suhu',
                        'humidity' => 'Kelembaban',
                        'light_lux' => 'Cahaya',
                        default => $rule->sensor_type,
                    };
                    
                    $unit = match ($rule->sensor_type) {
                        'temperature' => '°C',
                        'humidity' => '%',
                        'light_lux' => ' Lux',
                        default => '',
                    };

                    $value = $log->getAttribute($rule->sensor_type);
                    $message = sprintf(
                        'Peringatan! %s terdeteksi %s%s %s batas %s%s (Aturan: %s)',
                        $sensorName,
                        number_format($value, 1),
                        $unit,
                        $rule->operator,
                        number_format($rule->threshold, 1),
                        $unit,
                        $rule->name
                    );

                    // 1. Log to laravel.log
                    Log::warning('[SENSOR ALERT] ' . $message);

                    // 2. Save alert log to database
                    $alert = Alert::create([
                        'alert_rule_id' => $rule->id,
                        'sensor_log_id' => $log->id,
                        'message' => $message,
                        'triggered_value' => $value,
                        'is_read' => false,
                    ]);

                    // 3. Dispatch broadcast event for real-time WebSocket warning
                    event(new AlertTriggered($alert));

                    // 4. Send Telegram notification if credentials are set
                    self::sendTelegramNotification($message);

                    $triggeredCount++;
                }
            }
        }

        Cache::put('last_checked_sensor_log_id', $newLogs->last()->id);

        return $triggeredCount;
    }

    /**
     * Send Telegram notification if configured in .env
     */
    protected static function sendTelegramNotification(string $message): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (empty($token) || empty($chatId)) {
            return;
        }

        try {
            $response = Http::timeout(3)
                ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => "⚠️ *Peringatan IoT Sensor!*\n\n{$message}",
                    'parse_mode' => 'Markdown',
                ]);

            if (!$response->successful()) {
                Log::error('[TELEGRAM ALERT ERROR] Request failed; status: ' . $response->status());
            }
        } catch (\Exception $e) {
            Log::error('[TELEGRAM ALERT ERROR] Request exception');
        }
    }
}
