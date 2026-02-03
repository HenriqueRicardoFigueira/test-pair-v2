<?php

declare(strict_types=1);

namespace App\Domain;

class Order
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $customerId,
        public readonly float $amount,
        public readonly string $status,
        public readonly ?string $createdAt = null,
        public readonly ?Customer $customer = null
    ) {
    }

    public function withId(int $id): self
    {
        return new self($id, $this->customerId, $this->amount, $this->status, $this->createdAt, $this->customer);
    }

    public function withCustomer(Customer $customer): self
    {
        return new self($this->id, $this->customerId, $this->amount, $this->status, $this->createdAt, $customer);
    }
}
