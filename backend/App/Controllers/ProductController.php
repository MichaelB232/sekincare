<?php

namespace App\Controllers;

use App\Services\ProductService;
use \Exception;
use \Throwable;

class ProductController
{
    private ProductService $productService;
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function getAllProducts()
    {
        try {
            $products = $this->productService->getAllProducts();
            http_response_code(200);
            echo json_encode(['products' => $products]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function getProductsByCategory(int $category_id)
    {
        try {
            $products = $this->productService->getProductsByCategory($category_id);
            http_response_code(200);
            echo json_encode(['products' => $products]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function getProductDetail(int $product_id): void
    {
        try {
            $product = $this->productService->getProductDetail($product_id);
            http_response_code(200);
            echo json_encode(['data' => $product]);
        } catch (\Throwable $e) {
            // 1. Ambil Code
            $code = $e->getCode();

            // 2. Pastikan jadi Integer
            $intCode = (int)$code;

            // 3. Cek apakah ini kode HTTP valid (100-599)? 
            // Kalau bukan (misal: "42000" dari SQL), paksa jadi 500.
            $httpStatusCode = ($intCode >= 100 && $intCode <= 599) ? $intCode : 500;

            // 4. Kirim response
            http_response_code($httpStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function getAllCategories()
    {
        try {
            $categories = $this->productService->getAllCategories();
            http_response_code(200);
            echo json_encode(['categories' => $categories]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
