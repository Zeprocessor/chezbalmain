<?php

if (!function_exists('formatPrice')) {
    /**
     * Format price with currency (FCFA)
     */
    function formatPrice($price, $currency = 'FCFA')
    {
        return number_format($price, 0, ',', ' ') . ' ' . $currency;
    }
}

if (!function_exists('getCartService')) {
    /**
     * Get CartService instance
     */
    function getCartService()
    {
        return app(\App\Services\CartService::class);
    }
}

if (!function_exists('getWishlistService')) {
    /**
     * Get WishlistService instance
     */
    function getWishlistService()
    {
        return app(\App\Services\WishlistService::class);
    }
}

if (!function_exists('getOrderService')) {
    /**
     * Get OrderService instance
     */
    function getOrderService()
    {
        return app(\App\Services\OrderService::class);
    }
}

if (!function_exists('getReviewService')) {
    /**
     * Get ReviewService instance
     */
    function getReviewService()
    {
        return app(\App\Services\ReviewService::class);
    }
}

if (!function_exists('getSearchService')) {
    /**
     * Get SearchService instance
     */
    function getSearchService()
    {
        return app(\App\Services\SearchService::class);
    }
}

if (!function_exists('productImage')) {
    /**
     * Get product image URL
     */
    function productImage($imagePath, $default = null)
    {
        if ($imagePath) {
            return asset('storage/' . $imagePath);
        }

        return $default ?? asset('images/placeholder-product.png');
    }
}

if (!function_exists('renderStars')) {
    /**
     * Render star rating HTML
     */
    function renderStars($rating, $maxStars = 5)
    {
        $fullStars = floor($rating);
        $halfStar = ($rating - $fullStars) >= 0.5;
        $emptyStars = $maxStars - $fullStars - ($halfStar ? 1 : 0);

        $html = '';

        // Full stars
        for ($i = 0; $i < $fullStars; $i++) {
            $html .= '<svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>';
        }

        // Half star
        if ($halfStar) {
            $html .= '<svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20"><defs><linearGradient id="half"><stop offset="50%" stop-color="#FBBF24"/><stop offset="50%" stop-color="#D1D5DB"/></linearGradient></defs><path fill="url(#half)" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>';
        }

        // Empty stars
        for ($i = 0; $i < $emptyStars; $i++) {
            $html .= '<svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>';
        }

        return $html;
    }
}

if (!function_exists('truncateText')) {
    /**
     * Truncate text to specific length
     */
    function truncateText($text, $length = 100, $suffix = '...')
    {
        // mb_* required: cutting French accents mid-byte produces broken characters
        if (mb_strlen((string) $text) <= $length) {
            return $text;
        }

        return mb_substr((string) $text, 0, $length) . $suffix;
    }
}

if (!function_exists('orderStatusBadge')) {
    /**
     * Get order status badge HTML
     */
    function orderStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">En attente</span>',
            'confirmed' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Confirmée</span>',
            'processing' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">En traitement</span>',
            'shipped' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">Expédiée</span>',
            'delivered' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Livrée</span>',
            'cancelled' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Annulée</span>',
        ];

        return $badges[$status] ?? $status;
    }
}

if (!function_exists('paymentStatusBadge')) {
    /**
     * Get payment status badge HTML
     */
    function paymentStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">En attente</span>',
            'paid' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Payée</span>',
            'failed' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Échouée</span>',
        ];

        return $badges[$status] ?? $status;
    }
}
