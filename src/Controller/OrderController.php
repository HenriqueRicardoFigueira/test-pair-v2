<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\OrderService;

class OrderController
{
    public function __construct(
        private readonly OrderService $orderService
    ) {
    }

    public function create(array $data): array
    {
        // TODO: refatorar (separar responsabilidades)
        // Controller grande: validação, tratamento de erro e resposta misturados
        try {
            $customerId = isset($data['customer_id']) ? (int) $data['customer_id'] : 0;
            $amount = isset($data['amount']) ? (float) $data['amount'] : 0.0;
            $status = $data['status'] ?? 'pending';

            $order = $this->orderService->createOrder($customerId, $amount, $status);

            http_response_code(201);
            return [
                'id' => $order->id,
                'customer_id' => $order->customerId,
                'amount' => $order->amount,
                'status' => $order->status,
                'created_at' => $order->createdAt,
            ];
        } catch (\InvalidArgumentException $e) {
            http_response_code(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => 'Internal server error'];
        }
    }

    public function index(): array
    {
        // TODO: refatorar (separar responsabilidades)
        // Controller grande: formatação de resposta complexa
        $orders = $this->orderService->getAllOrders();

        http_response_code(200);
        return array_map(function ($order) {
            return [
                'id' => $order->id,
                'customer_id' => $order->customerId,
                'customer' => $order->customer ? [
                    'id' => $order->customer->id,
                    'name' => $order->customer->name,
                    'email' => $order->customer->email,
                ] : null,
                'amount' => $order->amount,
                'status' => $order->status,
                'created_at' => $order->createdAt,
            ];
        }, $orders);
    }
}
