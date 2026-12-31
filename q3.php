<?php

abstract class Transport {
    abstract public function calculateFare($distance);
}

interface GPSReadable {
    public function getLocation();
}

interface Bookable {
    public function book();
}

class Taxi extends Transport implements GPSReadable, Bookable {

    const BASE_FARE = 50;
    private $location;
    public function __construct($location) {
        $this->location = $location;
    }

    public function calculateFare($distance) {
        $rate = 15;
        return self::BASE_FARE + ($distance * $rate);
    }

    public function getLocation() {
        return $this->location;
    }

    public function book() {
        return "Taxi booked successfully";
    }

    public static function serviceName() {
        return "City Taxi Service";
    }
}

$taxi = new Taxi("Morbi");
echo "Service Name: " . Taxi::serviceName() . "<br>";
echo "Fare: " . $taxi->calculateFare(10) . "<br>";
echo "Location: " . $taxi->getLocation() . "<br>";
echo "Booking: " . $taxi->book() . "<br>";

?>