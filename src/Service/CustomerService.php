<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Customer;
use App\Repository\CustomerRepository;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepository $customerRepository
    ) {
    }

    public function createCustomer(string $name, string $email): Customer
    {
        // TODO: refatorar (separar responsabilidades)
        // Validação misturada com lógica de negócio
        if (empty($name)) {
            throw new \InvalidArgumentException('Name is required');
        }
        if (empty($email)) {
            throw new \InvalidArgumentException('Email is required');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email format');
        }

        $customer = new Customer(null, $name, $email);
        return $this->customerRepository->save($customer);
    }

    public function getCustomerById(int $id): ?Customer
    {
        return $this->customerRepository->findById($id);
    }
}
