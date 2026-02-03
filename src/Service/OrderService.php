<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Order;
use App\Repository\OrderRepository;
use App\Repository\CustomerRepository;

class OrderService
{
    public function __construct(
        private readonly OrderRepository $orderRepository,
        private readonly CustomerRepository $customerRepository
    ) {
    }

    public function createOrder(int $customerId, float $amount, string $status): Order
    {
        // TODO: corrigir bug de validação de amount
        // Problema: permite amount negativo ou zero
        // Deveria validar: amount > 0

        // TODO: introduzir enum de status e validar transições
        // Problema: status como string livre, aceita qualquer valor
        // Deveria ter enum e validar transições de estado

        if ($customerId <= 0) {
            throw new \InvalidArgumentException('Invalid customer ID');
        }

        $customer = $this->customerRepository->findById($customerId);
        if ($customer === null) {
            throw new \InvalidArgumentException('Customer not found');
        }

        $order = new Order(null, $customerId, $amount, $status);
        return $this->orderRepository->save($order);
    }

    public function getAllOrders(): array
    {
        // TODO: refatorar (separar responsabilidades)
        // Controller grande: método faz muitas coisas
        // Busca orders, depois busca customer para cada um (N+1 já está no repository)
        $orders = $this->orderRepository->findAll();
        
        // N+1: busca customer para cada order
        $ordersWithCustomer = [];
        foreach ($orders as $order) {
            $customer = $this->customerRepository->findById($order->customerId);
            $ordersWithCustomer[] = $order->withCustomer($customer);
        }

        return $ordersWithCustomer;
    }
}
