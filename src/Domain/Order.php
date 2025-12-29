<?php

namespace App\Domain;

class Order
{
    private string $id;
    private float $amount;
    private string $status;

    public function __construct(string $id, float $amount, string $status = 'pending')
    {
        $this->id = $id;
        $this->amount = $amount;
        $this->status = $status;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
