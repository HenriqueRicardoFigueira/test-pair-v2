<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CustomerService;

class CustomerController
{
    public function __construct(
        private readonly CustomerService $customerService
    ) {
    }

    public function create(array $data): array
    {
        // TODO: refatorar (separar responsabilidades)
        // Controller grande: validação, tratamento de erro e resposta misturados
        try {
            $name = $data['name'] ?? '';
            $email = $data['email'] ?? '';

            $customer = $this->customerService->createCustomer($name, $email);

            http_response_code(201);
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
            ];
        } catch (\InvalidArgumentException $e) {
            http_response_code(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => 'Internal server error'];
        }
    }

    public function show(int $id): array
    {
        // TODO: refatorar (separar responsabilidades)
        // Controller grande: lógica de resposta misturada
        $customer = $this->customerService->getCustomerById($id);

        if ($customer === null) {
            http_response_code(404);
            return ['error' => 'Customer not found'];
        }

        http_response_code(200);
        return [
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
        ];
    }
}
