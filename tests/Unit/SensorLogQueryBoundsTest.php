<?php

namespace Tests\Unit;

use App\Models\SensorLog;
use PHPUnit\Framework\TestCase;

class SensorLogQueryBoundsTest extends TestCase
{
    public function test_chart_hours_are_clamped_to_supported_range(): void
    {
        $this->assertSame(24, SensorLog::normalizeHours(null));
        $this->assertSame(1, SensorLog::normalizeHours(1));
        $this->assertSame(720, SensorLog::normalizeHours(999));
    }

    public function test_query_limits_are_clamped_to_supported_range(): void
    {
        $this->assertSame(100, SensorLog::normalizeLimit(null));
        $this->assertSame(10, SensorLog::normalizeLimit(1));
        $this->assertSame(500, SensorLog::normalizeLimit(9999));
    }
}
