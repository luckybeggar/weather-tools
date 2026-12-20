<?php

declare(strict_types=1);

namespace WeatherTools;

class WeatherTools {
    /**
     * Apparent temperature: model that shows how people feel the temperature.
     * Uses wind chill for cold conditions and heat index for warm ones.
     * @param float $temperatureC     Temperature in degrees Celsius
     * @param float $windSpeedKmH     Wind speed in km/h
     * @param float $relativeHumidity Relative humidity (between 0 and 1)
     * @param float $pressureHPa      Pressure in hPa (hectopascals, or millibars); reserved, currently unused
     * @return float
     */
    public function apparentTemperature(float $temperatureC, float $windSpeedKmH, float $relativeHumidity, float $pressureHPa): float {
        if ($temperatureC < 10) {
            return $this->windChill($temperatureC, $windSpeedKmH);
        }

        return $this->heatIndex($temperatureC, $relativeHumidity, $pressureHPa);
    }

    /**
     * Wind chill index (Environment Canada model).
     * @param float $temperatureC Temperature in degrees Celsius
     * @param float $windSpeedKmH Wind speed in km/h
     * @return float
     */
    public function windChill(float $temperatureC, float $windSpeedKmH): float {
        if ($temperatureC >= 10)
            return $temperatureC;

        if ($windSpeedKmH >= 4.8 && $windSpeedKmH <= 177) {
            $Rc = 13.12 + 0.6215 * $temperatureC + (0.3965 * $temperatureC - 11.37) * pow($windSpeedKmH, 0.16);
        } elseif ($windSpeedKmH < 4.8) {
            $Rc = $temperatureC + 0.2 * (0.1345 * $temperatureC - 1.59) * $windSpeedKmH;
        } else {
            $Rc = $temperatureC;
        }

        return (float) $Rc;
    }

    /**
     * Dew point (Magnus formula).
     * @param float $temperatureC     Temperature in degrees Celsius
     * @param float $relativeHumidity Relative humidity (between 0 and 1)
     * @return float
     */
    public function dewPoint(float $temperatureC, float $relativeHumidity): float
    {
        if ($temperatureC < 0 || $temperatureC > 60) {
            return $temperatureC;
        }

        if ($relativeHumidity < 0.01 || $relativeHumidity > 1) {
            return $temperatureC;
        }

        $a = 17.27;
        $b = 237.7;

        $alphaTR = (($a * $temperatureC) / ($b + $temperatureC)) + log($relativeHumidity);

        $Tr = ($b * $alphaTR) / ($a - $alphaTR);

        if ($Tr < 0 || $Tr > 50) {
            return $temperatureC;
        }

        return $Tr;
    }

    /**
     * Heat index (Rothfusz regression, Celsius coefficients).
     * Valid for temperatures above 27°C and relative humidity above 0.4;
     * for lower values the air temperature is returned as is.
     * @param float $temperatureC     Temperature in degrees Celsius
     * @param float $relativeHumidity Relative humidity (between 0 and 1)
     * @param float $pressureHPa      Pressure in hPa (hectopascals, or millibars); reserved, currently unused
     * @return float
     */
    public function heatIndex(float $temperatureC, float $relativeHumidity, float $pressureHPa): float
    {
        if (
            $temperatureC < 27
            || $relativeHumidity < 0.40
            || ($this->dewPoint($temperatureC, $relativeHumidity) < 12)
        ) {
            return $temperatureC;
        }

        // The Rothfusz regression expects relative humidity in percent (0-100),
        // while the public API uses a fraction (0-1).
        $rh = $relativeHumidity * 100;

        $c1 = -8.784695;
        $c2 = 1.61139411;
        $c3 = 2.338549;
        $c4 = -0.14611605;
        $c5 = -1.2308094 * 0.01;
        $c6 = -1.6424828 * 0.01;
        $c7 = 2.211732 * 0.001;
        $c8 = 7.2546 * 0.0001;
        $c9 = -3.582 * 0.000001;

        return $c1 + $c2 * $temperatureC + $c3 * $rh + $c4 * $temperatureC * $rh + $c5 * $temperatureC * $temperatureC + $c6 * $rh * $rh + $c7 * $temperatureC * $temperatureC * $rh + $c8 * $temperatureC * $rh * $rh + $c9 * $temperatureC * $temperatureC * $rh * $rh;
    }
}
