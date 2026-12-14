<?php

namespace App\Console\Commands;

use App\Services\AlertEngine;
use Illuminate\Console\Command;

class CheckAlerts extends Command
{
    protected $signature = 'sensor:check-alerts';

    protected $description = 'Check newly recorded sensor logs against active alert rules';

    public function handle()
    {
        $this->info('Checking sensor logs for alerts...');
        
        $triggered = AlertEngine::checkNewLogs();
        
        $this->info("Done. Triggered {$triggered} new alerts.");
        
        return Command::SUCCESS;
    }
}
