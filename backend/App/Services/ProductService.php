<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\CategoryRepository;
use \Exception;

class ProductService
{
    private ProductRepository $productRepository;
    private CategoryRepository $categoryRepository;
    private ReviewRepository $reviewRepository;

    public function __construct(ProductRepository $productRepo, CategoryRepository $categoryRepo, ReviewRepository $reviewRepo)
    {
        $this->productRepository = $productRepo;
        $this->categoryRepository = $categoryRepo;
        $this->reviewRepository = $reviewRepo;
        $this->categoryRepository = $categoryRepo;
    }

    public function getAllProducts(): array
    {
        return $this->productRepository->findAll();
    }
    public function getProductsByCategory(int $category_id)
    {
        return $this->productRepository->findAllByCategoryId($category_id);
    }
    public function getAllCategories()
    {
        return $this->categoryRepository->findAllCategory();
    }
    public function getProductDetail(int $product_id)
    {
        $product = $this->productRepository->findById($product_id);
        if (!$product) {
            throw new \Exception("Product not found", 404);
        }

        $reviews = $this->reviewRepository->findAllByProductId($product_id);

        // $category_id = $product->getCategoryId();
        // $similarItems = $this->productRepository->findAllByCategoryId($category_id);
        return [

            'product' => $product,
            'reviews' => $reviews,
            // 'similarItems' => $similarItems
        ];
    }
}
