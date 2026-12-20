<?php

declare(strict_types=1);

namespace WeatherTools\Tests;

use PHPUnit\Framework\TestCase;
use WeatherTools\WeatherTools;

final class ApparentTemperatureTest extends TestCase
{
    /** @var WeatherTools */
    private $weather;

    protected function setUp(): void
    {
        $this->weather = new WeatherTools();
    }

    public function testColdWeatherUsesWindChill(): void
    {
        self::assertSame(
            $this->weather->windChill(-5, 30),
            $this->weather->apparentTemperature(-5, 30, 0.8, 1013)
        );
    }

    public function testWarmWeatherUsesHeatIndex(): void
    {
        self::assertSame(
            $this->weather->heatIndex(30, 0.8, 1013),
            $this->weather->apparentTemperature(30, 5, 0.8, 1013)
        );
    }

    public function testHumidityIsIgnoredWhenCold(): void
    {
        self::assertSame(
            $this->weather->apparentTemperature(-5, 30, 0.3, 1013),
            $this->weather->apparentTemperature(-5, 30, 0.9, 1013)
        );
    }

    public function testMildWeatherReturnsAirTemperature(): void
    {
        self::assertSame(15.0, $this->weather->apparentTemperature(15, 5, 0.8, 1013));
    }

    public function testBoundaryAt10CUsesHeatIndex(): void
    {
        self::assertSame(10.0, $this->weather->apparentTemperature(10, 5, 0.8, 1013));
    }
}
