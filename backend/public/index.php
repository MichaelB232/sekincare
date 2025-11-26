<?php
// File: backend/public/index.php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Controllers\AuthController;
use App\Controllers\ProductController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\ReviewController;
use App\Controllers\UserController;
use App\Controllers\DashboardController;

use App\Services\AuthService;
use App\Services\ProductService;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\ReviewService;
use App\Services\UserService;
use App\Services\DashboardService;

use App\Repositories\UserRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ProductVariantRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\AddressRepository;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

try {
    $db = Database::connect();
    $jwtSecretKey = 'RADITYAPASTAGIGI';

    $url = $_GET['url'] ?? '';
    $urlParts = explode('/', rtrim($url, '/'));

    $method = $_SERVER['REQUEST_METHOD'];
    $inputData = json_decode(file_get_contents('php://input'), true) ?? [];

    $apiPrefix = $urlParts[0] ?? null;
    $version   = $urlParts[1] ?? null;
    $resource  = $urlParts[2] ?? null;
    $id        = $urlParts[3] ?? null;
    $action    = $urlParts[4] ?? null;

    if ($apiPrefix !== 'api' || $version !== 'v1') {
        throw new Exception("API endpoint not found", 404);
    }

    $loggedInUserId = null;
    $isPublic = false;

    if ($resource === 'auth') $isPublic = true;
    if ($resource === 'products' && $method === 'GET') $isPublic = true;
    if ($resource === 'categories' && $method === 'GET') $isPublic = true;
    if ($resource === 'dashboard' && $method === 'GET') $isPublic = true;

    if (!$isPublic) {
        $token = null;
        $headers = apache_request_headers();

        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
        } else {
            $authHeader = null;
        }

        if ($authHeader && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
        }

        if (!$token) {
            throw new Exception("Unauthorized: Token not provided.", 401);
        }

        try {
            $payload = JWT::decode($token, new Key($jwtSecretKey, 'HS256'));
            $loggedInUserId = $payload->data->userId;
        } catch (Exception $e) {
            throw new Exception("Unauthorized: Invalid token.", 401);
        }
    }

    $userRepo       = new UserRepository($db);
    $productRepo    = new ProductRepository($db);
    $variantRepo    = new ProductVariantRepository($db);
    $categoryRepo   = new CategoryRepository($db);
    $cartRepo       = new CartRepository($db);
    $orderRepo      = new OrderRepository($db);
    $paymentRepo    = new PaymentRepository($db);
    $reviewRepo     = new ReviewRepository($db);
    $addressRepo    = new AddressRepository($db);

    $authService    = new AuthService($userRepo, $jwtSecretKey);
    $productService = new ProductService($productRepo, $categoryRepo, $reviewRepo);
    $cartService    = new CartService($cartRepo, $variantRepo);
    $orderService   = new OrderService($orderRepo, $cartRepo, $paymentRepo, $addressRepo);
    $reviewService  = new ReviewService($reviewRepo);
    $userService    = new UserService($userRepo, $addressRepo);
    $dashboardService = new DashboardService($productRepo);

    $authController    = new AuthController($authService);
    $productController = new ProductController($productService);
    $cartController    = new CartController($cartService);
    $orderController   = new OrderController($orderService);
    $reviewController  = new ReviewController($reviewService);
    $userController    = new UserController($userService);
    $dashboardController = new DashboardController($dashboardService);

    switch ($resource) {
        case 'auth':
            if ($id === 'me' && $method === 'GET') {
                $authController->handleMe($loggedInUserId);
            } elseif ($id === 'register' && $method === 'POST') {
                $authController->register($inputData);
            } elseif ($id === 'login' && $method === 'POST') {
                $authController->login($inputData);
            } elseif ($id === 'logout' && $method === 'POST') {
                $authController->logout();
            }
            break;

        case 'products':
            if ($method === 'GET') {
                if ($id && $action === 'reviews') {
                    $reviewController->getReviewsForProduct((int)$id);
                } elseif ($id) {
                    $productController->getProductDetail((int)$id);
                } else {
                    $productController->getAllProducts();
                }
            }
            break;

        case 'categories':
            if ($method === 'GET') {
                if ($id && $action === 'products') {
                    $productController->getProductsByCategory((int)$id);
                } else {
                    $productController->getAllCategories();
                }
            }
            break;

        case 'cart':
            if ($method === 'GET') {
                $cartController->getCart($loggedInUserId);
            } elseif ($method === 'POST' && $id === 'items') {
                $cartController->addItem($loggedInUserId, $inputData);
            } elseif ($method === 'PUT' && $id === 'items' && is_numeric($action)) {
                $cartController->updateQuantity($loggedInUserId, (int)$action, $inputData);
            } elseif ($method === 'DELETE' && $id === 'items' && is_numeric($action)) {
                $cartController->removeItem($loggedInUserId, (int)$action);
            }
            break;

        case 'orders':
            if ($method === 'POST') {
                $orderController->createOrder($loggedInUserId, $inputData);
            } elseif ($method === 'GET') {
                if ($id) {
                    $orderController->getOrderDetail($loggedInUserId, (int)$id);
                } else {
                    $orderController->listUserOrders($loggedInUserId);
                }
            }
            break;

        case 'reviews':
            if ($method === 'POST') {
                $reviewController->submitReview($loggedInUserId, $inputData);
            } elseif ($method === 'DELETE' && $id) {
                $reviewController->deleteReview((int)$id, $loggedInUserId);
            }
            break;

        case 'users':
            if ($id === 'profile') {
                if ($method === 'GET') $userController->getProfile($loggedInUserId);
                if ($method === 'PUT') $userController->updateProfile($loggedInUserId, $inputData);
            } elseif ($id === 'change-password' && $method === 'POST') {
                $userController->changePassword($loggedInUserId, $inputData);
            } elseif ($id === 'addresses') {
                if ($method === 'GET') $userController->getAddress($loggedInUserId);
                if ($method === 'POST') $userController->addAddresses($loggedInUserId, $inputData);
            } elseif ($id === 'addresses' && is_numeric($action) && $method === 'DELETE') {
                $userController->deleteAddresses($loggedInUserId, (int)$action);
            }
            break;

        case 'dashboard':
            if ($method === 'GET') {
                $dashboardController->getDashboard();
            }
            break;

        default:
            throw new Exception("Endpoint not found", 404);
    }
} catch (Throwable $e) {

    $code = $e->getCode();

    $intCode = (int)$code;
    $httpCode = ($intCode >= 100 && $intCode <= 599) ? $intCode : 500;

    http_response_code($httpCode);

    // Mengirim pesan error asli
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
