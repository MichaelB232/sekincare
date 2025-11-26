<?php

namespace App\Controllers;

use App\Services\ReviewService;
use \Throwable;
use \Exception;

class ReviewController
{
    private ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }
    public function submitReview(int $user_id, array $data)
    {
        try {
            if (empty($data['rating']) || empty($data['product_id'])) {
                throw new Exception("Rating is required", 400);
            }
            $product_id = $data['product_id'];
            $rating = $data['rating'];
            $comment = $data['comment'];
            $this->reviewService->submitReview($user_id, $product_id, $rating, $comment);
            http_response_code(201);
            echo json_encode(['message' => 'Successfully added a comment']);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function getReviewsForProduct(int $product_id)
    {
        try {
            $productReview = $this->reviewService->getReviewsForProduct($product_id);
            http_response_code(200);
            echo json_encode(['product_review' => $productReview]);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function deleteReview(int $review_id, int $user_id)
    {
        try {
            $this->reviewService->deleteReview($review_id, $user_id);
            http_response_code(200);
            echo json_encode(['message' => 'Review deleted']);
        } catch (\Throwable $e) {
            $httpsStatusCode = $e->getCode() >= 400 ? $e->getCode() : 400;
            http_response_code($httpsStatusCode);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
