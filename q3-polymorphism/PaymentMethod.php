<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
