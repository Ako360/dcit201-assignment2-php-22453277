<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getFoodSummary(): string
    {
        return $this->getSummary() . " | Expires: {$this->expiryDate}";
    }
}
