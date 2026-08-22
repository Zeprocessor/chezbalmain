<?php

namespace App\Services;

use App\Models\Wishlist;
use App\Models\Product;

class WishlistService
{
    /**
     * Add product to wishlist
     */
    public function addToWishlist(int $userId, int $productId): bool
    {
        // Check if product exists and is active
        $product = Product::where('id', $productId)
            ->where('is_active', true)
            ->first();

        if (!$product) {
            return false;
        }

        // Check if already in wishlist
        $exists = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            return true; // Already in wishlist
        }

        // Add to wishlist
        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        return true;
    }

    /**
     * Remove product from wishlist
     */
    public function removeFromWishlist(int $userId, int $productId): bool
    {
        $deleted = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();

        return $deleted > 0;
    }

    /**
     * Toggle product in wishlist (add if not present, remove if present)
     */
    public function toggleWishlist(int $userId, int $productId): bool
    {
        $exists = $this->isInWishlist($userId, $productId);

        if ($exists) {
            return $this->removeFromWishlist($userId, $productId);
        } else {
            return $this->addToWishlist($userId, $productId);
        }
    }

    /**
     * Check if product is in user's wishlist
     */
    public function isInWishlist(int $userId, int $productId): bool
    {
        return Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Get user's wishlist with product details
     */
    public function getUserWishlist(int $userId)
    {
        return Wishlist::with(['product.images', 'product.category'])
            ->where('user_id', $userId)
            ->latest()
            ->get()
            ->pluck('product')
            ->filter(); // Remove null products (in case of deleted products)
    }

    /**
     * Get wishlist count for user
     */
    public function getWishlistCount(int $userId): int
    {
        return Wishlist::where('user_id', $userId)->count();
    }

    /**
     * Clear entire wishlist
     */
    public function clearWishlist(int $userId): bool
    {
        Wishlist::where('user_id', $userId)->delete();

        return true;
    }

    /**
     * Get product IDs in user's wishlist (for quick checking)
     */
    public function getUserWishlistProductIds(int $userId): array
    {
        return Wishlist::where('user_id', $userId)
            ->pluck('product_id')
            ->toArray();
    }
}
