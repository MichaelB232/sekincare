<?php

namespace App\Services;

use App\Models\Review;
use App\Repositories\ReviewRepository;
use \Exception;

class ReviewService
{
    private ReviewRepository $reviewRepository;
    public function __construct(ReviewRepository $reviewRepo)
    {
        $this->reviewRepository = $reviewRepo;
    }

    public function getReviewsForProduct(int $product_id)
    {
        return $this->reviewRepository->findAllByProductId($product_id);
    }
    public function submitReview(int $userId, int $productId, int $rating, string $comment)
    {
        if ($rating < 0 || $rating > 5) {
            throw new Exception("Rating must be in range 1-5", 400);
        }

        $existingReview = $this->reviewRepository->findByUserAndProduct($userId, $productId);

        if (!$existingReview) {
            $review = new Review();
            $review->setRating($rating);
            $review->setProductId($productId);
            $review->setComment($comment);
            $review->setUserId($userId);
            $this->reviewRepository->save($review);
        } else {
            $existingReview->setRating($rating);
            $existingReview->setComment($comment);
            $this->reviewRepository->save($existingReview);
        }
    }
    public function deleteReview(int $reviewId, int $userId): bool
    {
        $isDeleted = $this->reviewRepository->deleteReview($reviewId, $userId);
        if (!$isDeleted) {
            throw new \Exception("Review not found or permission denied", 404);
        }
        return true;
    }
}
