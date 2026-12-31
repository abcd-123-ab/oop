<?php

class Thermostat {
    public function getTemperature() {
        return 25;
    }
}

class SmartHome {

    private $thermostat;
    public function __construct(Thermostat $thermostat) {
        $this->thermostat = $thermostat;
    }

    public function getRoomStatus() {
        $temperature = $this->thermostat->getTemperature();
        return "Current Room Temperature: " . $temperature . "°C";
    }
}

$thermostat = new Thermostat();
$smartHome = new SmartHome($thermostat);
echo $smartHome->getRoomStatus();

?>