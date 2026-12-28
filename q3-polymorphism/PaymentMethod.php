<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
