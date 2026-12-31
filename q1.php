<?php

class Product {
    public $name;
    public $quantity;
    private $price;

    public function __construct($name, $price, $quantity) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function getPrice() {
        return $this->price;
    }

    public function calculateTotal() {
        return $this->price * $this->quantity;
    }
}

$product1 = new Product("Tablet", 50000, 2);

$product2 = new Product("I Pad", 20000, 3);

echo "Product 1 Details<br>";
echo "Name: " . $product1->name . "<br>";
echo "Price: " . $product1->getPrice() . "<br>";
echo "Quantity: " . $product1->quantity . "<br>";
echo "Total Value: " . $product1->calculateTotal() . "<br><br>";

echo "Product 2 Details<br>";
echo "Name: " . $product2->name . "<br>";
echo "Price: " . $product2->getPrice() . "<br>";
echo "Quantity: " . $product2->quantity . "<br>";
echo "Total Value: " . $product2->calculateTotal() . "<br>";

?>