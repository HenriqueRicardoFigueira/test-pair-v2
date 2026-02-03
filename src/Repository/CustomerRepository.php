<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Customer;
use PDO;

class CustomerRepository
{
    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    public function save(Customer $customer): Customer
    {
        if ($customer->id === null) {
            $stmt = $this->pdo->prepare('INSERT INTO customers (name, email) VALUES (:name, :email)');
            $stmt->execute([
                'name' => $customer->name,
                'email' => $customer->email,
            ]);
            return $customer->withId((int) $this->pdo->lastInsertId());
        }

        $stmt = $this->pdo->prepare('UPDATE customers SET name = :name, email = :email WHERE id = :id');
        $stmt->execute([
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
        ]);
        return $customer;
    }

    public function findById(int $id): ?Customer
    {
        $stmt = $this->pdo->prepare('SELECT id, name, email FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Customer(
            (int) $row['id'],
            $row['name'],
            $row['email']
        );
    }
}
