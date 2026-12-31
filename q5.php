<?php

class ElectronicDevice {
    protected $brand;

    public function __construct($brand) {
        $this->brand = $brand;
    }
    public function description() {
        return "Brand: " . $this->brand;
    }
}

interface Connectable {
    public function connect();
}

class Printer extends ElectronicDevice implements Connectable {
    private $model;
    public static $count = 0;
    const CONNECTION_TYPE = "USB";
    public function __construct($brand, $model) {
        parent::__construct($brand);
        $this->model = $model;
        self::$count++;
    }

    public function getModel() {
        return $this->model;
    }

    public function description() {
        return parent::description() . " - Model: " . $this->model;
    }

    public function connect() {
        return "Connected using " . self::CONNECTION_TYPE;
    }
}

$printer1 = new Printer("Brother", "LaserJet 1020");
$printer2 = new Printer("Canon", "Pixma G3010");
echo "Printer 1 Details<br>";
echo $printer1->description() . "<br>";
echo "Model: " . $printer1->getModel() . "<br>";
echo "Connection: " . $printer1->connect() . "<br><br>";
echo "Printer 2 Details<br>";
echo $printer2->description() . "<br>";
echo "Model: " . $printer2->getModel() . "<br>";
echo "Connection: " . $printer2->connect() . "<br><br>";
echo "Total Printers: " . Printer::$count;

?>