# WeatherTools

## Overview
WeatherTools is a set of php methods to work on weather data.

## Features
### Get apparent temperature
* apparentTemperature(float $temperatureC, float $windSpeedKmH, float $relativeHumidity, float $pressureHPa) : Get apparent temperature. Uses wind chill or heat index calculation based on temperature.

    * $temperatureC     : Temperature in degrees Сelsius
    * $windSpeedKmH     : Wind speed in km/h
    * $relativeHumidity : Relative humidity (between 0 and 1)
    * $pressureHPa      : Pressure in hPa (hectopascals, or millibars)

### Calculate heat index

* heatIndex(float $temperatureC, float $relativeHumidity, float $pressureHPa) : Heat index for temperatures above 27°C and relative humidity above 0.4. $relativeHumidity is between 0 and 1.

### Calculate wind chill index

* windChill(float $temperatureC, float $windSpeedKmH) : Wind chill for temperatures below 10°C.

### Calculate dew point

* dewPoint(float $temperatureC, float $relativeHumidity) : Dew point. $relativeHumidity is between 0 and 1.
 
