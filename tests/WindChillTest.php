<?php

declare(strict_types=1);

namespace WeatherTools\Tests;

use PHPUnit\Framework\TestCase;
use WeatherTools\WeatherTools;

final class WindChillTest extends TestCase
{
    /** @var WeatherTools */
    private $weather;

    protected function setUp(): void
    {
        $this->weather = new WeatherTools();
    }

    /**
     * Must reproduce the Environment Canada wind chill formula.
     *
     * @dataProvider environmentCanadaProvider
     */
    public function testMatchesEnvironmentCanadaFormula(float $temperatureC, float $windSpeedKmH): void
    {
        $v = $windSpeedKmH ** 0.16;
        $expected = 13.12 + 0.6215 * $temperatureC - 11.37 * $v + 0.3965 * $temperatureC * $v;

        self::assertEqualsWithDelta($expected, $this->weather->windChill($temperatureC, $windSpeedKmH), 0.01);
    }

    public function environmentCanadaProvider(): array
    {
        return [
            '-5C, 30 km/h' => [-5, 30],
            '-20C, 60 km/h' => [-20, 60],
            '0C, 20 km/h' => [0, 20],
            '5C, 50 km/h' => [5, 50],
        ];
    }

    public function testKnownValue(): void
    {
        // -5°C with 30 km/h wind feels like -13°C (Environment Canada)
        self::assertEqualsWithDelta(-13.0, $this->weather->windChill(-5, 30), 0.02);
    }

    public function testLightWindUsesLinearApproximation(): void
    {
        // Below 4.8 km/h: T + 0.2 * (0.1345*T - 1.59) * V
        // For T = 0°C and V = 3 km/h this is -0.954°C.
        self::assertEqualsWithDelta(-0.954, $this->weather->windChill(0, 3), 0.001);
    }

    public function testBranchesAreContinuousAt48Kmh(): void
    {
        self::assertEqualsWithDelta(
            $this->weather->windChill(-10, 4.8),
            $this->weather->windChill(-10, 4.799),
            0.02
        );
    }

    public function testReturnsAirTemperatureAt10CAndAbove(): void
    {
        self::assertSame(10.0, $this->weather->windChill(10, 30));
        self::assertSame(15.0, $this->weather->windChill(15, 30));
    }

    public function testReturnsAirTemperatureAbove177Kmh(): void
    {
        self::assertSame(-5.0, $this->weather->windChill(-5, 200));
    }

    public function testReturnsAirTemperatureWithoutWind(): void
    {
        self::assertSame(-5.0, $this->weather->windChill(-5, 0));
    }
}
