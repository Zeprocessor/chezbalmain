<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class ReviewService
{
    /**
     * Create a new review
     */
    public function createReview(int $userId, int $productId, int $rating, string $comment, ?string $title = null): ?Review
    {
        // Validate rating
        if ($rating < 1 || $rating > 5) {
            throw new \Exception('La note doit être entre 1 et 5.');
        }

        // Check if product exists
        $product = Product::find($productId);
        if (!$product) {
            throw new \Exception('Produit introuvable.');
        }

        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingReview) {
            throw new \Exception('Vous avez déjà laissé un avis pour ce produit.');
        }

        // Check if user has purchased this product
        $hasPurchased = $this->hasUserPurchasedProduct($userId, $productId);

        // Create review
        $review = Review::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'is_verified_purchase' => $hasPurchased,
            'is_approved' => false, // Requires admin approval
        ]);

        return $review;
    }

    /**
     * Update existing review
     */
    public function updateReview(int $reviewId, int $userId, int $rating, string $comment, ?string $title = null): bool
    {
        // Validate rating
        if ($rating < 1 || $rating > 5) {
            throw new \Exception('La note doit être entre 1 et 5.');
        }

        $review = Review::where('id', $reviewId)
            ->where('user_id', $userId)
            ->first();

        if (!$review) {
            throw new \Exception('Avis introuvable.');
        }

        $review->update([
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'is_approved' => false, // Reset approval after edit
        ]);

        return true;
    }

    /**
     * Delete review
     */
    public function deleteReview(int $reviewId, int $userId): bool
    {
        $deleted = Review::where('id', $reviewId)
            ->where('user_id', $userId)
            ->delete();

        return $deleted > 0;
    }

    /**
     * Approve review (admin only)
     */
    public function approveReview(int $reviewId): bool
    {
        $review = Review::find($reviewId);

        if (!$review) {
            return false;
        }

        $review->update(['is_approved' => true]);

        return true;
    }

    /**
     * Reject/unapprove review (admin only)
     */
    public function rejectReview(int $reviewId): bool
    {
        $review = Review::find($reviewId);

        if (!$review) {
            return false;
        }

        $review->update(['is_approved' => false]);

        return true;
    }

    /**
     * Get approved reviews for a product
     */
    public function getProductReviews(int $productId, int $perPage = 10)
    {
        return Review::with('user')
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get all reviews for a product (admin only)
     */
    public function getAllProductReviews(int $productId, int $perPage = 10)
    {
        return Review::with('user')
            ->where('product_id', $productId)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get pending reviews (admin only)
     */
    public function getPendingReviews(int $perPage = 20)
    {
        return Review::with(['user', 'product'])
            ->where('is_approved', false)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get average rating for a product
     */
    public function getAverageRating(int $productId): float
    {
        $average = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->avg('rating');

        return round($average ?? 0, 1);
    }

    /**
     * Get rating distribution for a product
     */
    public function getRatingDistribution(int $productId): array
    {
        $distribution = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];

        $reviews = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->get();

        foreach ($reviews as $review) {
            $distribution[$review->rating] = $review->count;
        }

        return $distribution;
    }

    /**
     * Get total review count for a product
     */
    public function getReviewCount(int $productId): int
    {
        return Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->count();
    }

    /**
     * Check if user has purchased a product
     */
    protected function hasUserPurchasedProduct(int $userId, int $productId): bool
    {
        return OrderItem::whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->whereIn('status', ['delivered', 'processing', 'shipped']);
            })
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Check if user can review a product
     */
    public function canUserReviewProduct(int $userId, int $productId): bool
    {
        // Check if already reviewed
        $hasReviewed = Review::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();

        if ($hasReviewed) {
            return false;
        }

        // Check if purchased (optional - can allow reviews from non-purchasers)
        // return $this->hasUserPurchasedProduct($userId, $productId);

        // Allow all authenticated users to review
        return true;
    }

    /**
     * Get user's reviews
     */
    public function getUserReviews(int $userId, int $perPage = 10)
    {
        return Review::with('product')
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get review statistics (for admin dashboard)
     */
    public function getReviewStatistics(): array
    {
        $totalReviews = Review::count();
        $approvedReviews = Review::where('is_approved', true)->count();
        $pendingReviews = Review::where('is_approved', false)->count();
        $verifiedPurchaseReviews = Review::where('is_verified_purchase', true)->count();
        $averageRating = Review::where('is_approved', true)->avg('rating');

        return [
            'total_reviews' => $totalReviews,
            'approved_reviews' => $approvedReviews,
            'pending_reviews' => $pendingReviews,
            'verified_purchase_reviews' => $verifiedPurchaseReviews,
            'average_rating' => round($averageRating ?? 0, 1),
        ];
    }
}
