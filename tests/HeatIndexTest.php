<?php

declare(strict_types=1);

namespace WeatherTools\Tests;

use PHPUnit\Framework\TestCase;
use WeatherTools\WeatherTools;

final class HeatIndexTest extends TestCase
{
    /** @var WeatherTools */
    private $weather;

    protected function setUp(): void
    {
        $this->weather = new WeatherTools();
    }

    /**
     * The Celsius coefficients must reproduce the canonical Rothfusz
     * regression, which is defined in Fahrenheit with RH in percent.
     *
     * @dataProvider validConditionsProvider
     */
    public function testMatchesCanonicalRothfuszFormula(float $temperatureC, float $relativeHumidity): void
    {
        $expectedF = $this->rothfuszFahrenheit($temperatureC * 9 / 5 + 32, $relativeHumidity * 100);
        $expectedC = ($expectedF - 32) * 5 / 9;

        self::assertEqualsWithDelta(
            $expectedC,
            $this->weather->heatIndex($temperatureC, $relativeHumidity, 1013),
            0.01
        );
    }

    public function validConditionsProvider(): array
    {
        return [
            '30C, 80%' => [30, 0.8],
            '35C, 70%' => [35, 0.7],
            '32.2C, 40%' => [32.2, 0.4],
            '40C, 55%' => [40, 0.55],
            '28C, 90%' => [28, 0.9],
        ];
    }

    public function testKnownValue(): void
    {
        // 30°C with 80% humidity feels like about 37.7°C
        self::assertEqualsWithDelta(37.67, $this->weather->heatIndex(30, 0.8, 1013), 0.01);
    }

    public function testReturnsAirTemperatureBelow27C(): void
    {
        self::assertSame(20.0, $this->weather->heatIndex(20, 0.8, 1013));
    }

    public function testReturnsAirTemperatureBelow40PercentHumidity(): void
    {
        self::assertSame(30.0, $this->weather->heatIndex(30, 0.3, 1013));
    }

    public function testPressureIsIgnored(): void
    {
        self::assertSame(
            $this->weather->heatIndex(30, 0.8, 1013),
            $this->weather->heatIndex(30, 0.8, 900)
        );
    }

    /**
     * Canonical Rothfusz regression: Fahrenheit, RH in percent.
     */
    private function rothfuszFahrenheit(float $tF, float $rh): float
    {
        return -42.379
            + 2.04901523 * $tF
            + 10.14333127 * $rh
            - 0.22475541 * $tF * $rh
            - 6.83783e-3 * $tF * $tF
            - 5.481717e-2 * $rh * $rh
            + 1.22874e-3 * $tF * $tF * $rh
            + 8.5282e-4 * $tF * $rh * $rh
            - 1.99e-6 * $tF * $tF * $rh * $rh;
    }
}
