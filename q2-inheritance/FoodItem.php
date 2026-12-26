<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 2

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        // Y-m-d strings sort in date order, so they can be compared directly
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
