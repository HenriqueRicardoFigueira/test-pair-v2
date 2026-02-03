<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\CustomerController;
use App\Controller\OrderController;
use App\Database;
use App\Repository\CustomerRepository;
use App\Repository\OrderRepository;
use App\Service\CustomerService;
use App\Service\OrderService;

// Inicializar dependências
$pdo = Database::getInstance();
$customerRepository = new CustomerRepository($pdo);
$orderRepository = new OrderRepository($pdo);
$customerService = new CustomerService($customerRepository);
$orderService = new OrderService($orderRepository, $customerRepository);
$customerController = new CustomerController($customerService);
$orderController = new OrderController($orderService);

// Obter método e URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Rotas
if ($method === 'POST' && $uri === '/customers') {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
    $response = $customerController->create($data);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if ($method === 'GET' && preg_match('#^/customers/(\d+)$#', $uri, $matches)) {
    $id = (int) $matches[1];
    $response = $customerController->show($id);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if ($method === 'POST' && $uri === '/orders') {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
    $response = $orderController->create($data);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if ($method === 'GET' && $uri === '/orders') {
    $response = $orderController->index();
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Rota não encontrada
http_response_code(404);
header('Content-Type: application/json');
echo json_encode(['error' => 'Not found']);
