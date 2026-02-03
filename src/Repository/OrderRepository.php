<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Order;
use PDO;

class OrderRepository
{
    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    public function save(Order $order): Order
    {
        if ($order->id === null) {
            $stmt = $this->pdo->prepare('INSERT INTO orders (customer_id, amount, status, created_at) VALUES (:customer_id, :amount, :status, :created_at)');
            $stmt->execute([
                'customer_id' => $order->customerId,
                'amount' => $order->amount,
                'status' => $order->status,
                'created_at' => $order->createdAt ?? date('Y-m-d H:i:s'),
            ]);
            return $order->withId((int) $this->pdo->lastInsertId());
        }

        $stmt = $this->pdo->prepare('UPDATE orders SET customer_id = :customer_id, amount = :amount, status = :status WHERE id = :id');
        $stmt->execute([
            'id' => $order->id,
            'customer_id' => $order->customerId,
            'amount' => $order->amount,
            'status' => $order->status,
        ]);
        return $order;
    }

    public function findAll(): array
    {
        // TODO: otimizar para evitar N+1 (JOIN)
        // Atualmente faz N+1: busca orders e depois busca customer para cada order
        $stmt = $this->pdo->query('SELECT id, customer_id, amount, status, created_at FROM orders ORDER BY created_at DESC');
        $orders = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orders[] = new Order(
                (int) $row['id'],
                (int) $row['customer_id'],
                (float) $row['amount'],
                $row['status'],
                $row['created_at']
            );
        }

        return $orders;
    }

    public function findById(int $id): ?Order
    {
        // TODO: corrigir SQL injection usando prepared statements
        // Problema: concatenação direta de variável na query
        $sql = "SELECT id, customer_id, amount, status, created_at FROM orders WHERE id = " . $id;
        $stmt = $this->pdo->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Order(
            (int) $row['id'],
            (int) $row['customer_id'],
            (float) $row['amount'],
            $row['status'],
            $row['created_at']
        );
    }
}
