<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProtocolContextLoader
{
    public function loadContextForQuery(string $query): string
    {
        $directory = config('iot.protocol_path', storage_path('app/private/protocols'));
        if (!Str::contains(Str::lower($query), ['protocol', 'protokol', 'sop', 'procedure', 'calibration', 'kalibrasi'])) {
            return '';
        }
        $path = $directory . DIRECTORY_SEPARATOR . 'protocol.md';
        if (!File::exists($path) || is_link($path) || !is_file($path)) {
            return '';
        }
        return "\n--- USER-PROVIDED PROTOCOL CONTEXT ---\n" . Str::limit(File::get($path), 6000) . "\n";
    }
}
