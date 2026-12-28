<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummaryWithWarranty(): string
    {
        return $this->getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}
