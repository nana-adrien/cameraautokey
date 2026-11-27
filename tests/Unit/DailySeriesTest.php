<?php

namespace Tests\Unit;

use App\Support\DailySeries;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class DailySeriesTest extends TestCase
{
    public function test_every_day_is_present_and_missing_days_are_zero(): void
    {
        $series = DailySeries::fill(Carbon::parse('2026-11-01'), 3, ['2026-11-02' => '4'], 'd/m');

        $this->assertSame([
            ['label' => '01/11', 'value' => 0],
            ['label' => '02/11', 'value' => 4],
            ['label' => '03/11', 'value' => 0],
        ], $series->all());
    }
}
