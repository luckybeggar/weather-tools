<?php

declare(strict_types=1);

namespace WeatherTools\Tests;

use PHPUnit\Framework\TestCase;
use WeatherTools\WeatherTools;

final class DewPointTest extends TestCase
{
    /** @var WeatherTools */
    private $weather;

    protected function setUp(): void
    {
        $this->weather = new WeatherTools();
    }

    /**
     * Must reproduce the Magnus formula.
     *
     * @dataProvider magnusProvider
     */
    public function testMatchesMagnusFormula(float $temperatureC, float $relativeHumidity): void
    {
        $a = 17.27;
        $b = 237.7;
        $gamma = log($relativeHumidity) + $a * $temperatureC / ($b + $temperatureC);
        $expected = $b * $gamma / ($a - $gamma);

        self::assertEqualsWithDelta($expected, $this->weather->dewPoint($temperatureC, $relativeHumidity), 0.01);
    }

    public function magnusProvider(): array
    {
        return [
            '30C, 80%' => [30, 0.8],
            '20C, 50%' => [20, 0.5],
            '25C, 100%' => [25, 1.0],
            '10C, 60%' => [10, 0.6],
        ];
    }

    public function testKnownValue(): void
    {
        self::assertEqualsWithDelta(26.16, $this->weather->dewPoint(30, 0.8), 0.01);
    }

    public function testSaturationReturnsTemperature(): void
    {
        self::assertEqualsWithDelta(25.0, $this->weather->dewPoint(25, 1.0), 0.01);
    }

    /**
     * @dataProvider outOfRangeProvider
     */
    public function testReturnsAirTemperatureForOutOfRangeInput(float $temperatureC, float $relativeHumidity): void
    {
        self::assertSame($temperatureC, $this->weather->dewPoint($temperatureC, $relativeHumidity));
    }

    public function outOfRangeProvider(): array
    {
        return [
            'temperature below 0' => [-5, 0.5],
            'temperature above 60' => [70, 0.5],
            'humidity below 1%' => [20, 0.001],
            'humidity above 100%' => [20, 1.5],
            'dew point would be below 0' => [0, 0.01],
        ];
    }

    public function testDewPointIncreasesWithHumidity(): void
    {
        self::assertGreaterThan($this->weather->dewPoint(20, 0.8), $this->weather->dewPoint(20, 0.9));
    }
}
