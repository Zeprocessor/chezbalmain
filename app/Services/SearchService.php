<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class SearchService
{
    /**
     * Search products with advanced filters
     */
    public function search(array $filters = [], int $perPage = 12)
    {
        $query = Product::with(['category', 'images', 'reviews'])
            ->where('is_active', true);

        // Text search
        if (!empty($filters['query'])) {
            $searchTerm = $filters['query'];
            $query->where(function (Builder $q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('short_description', 'like', "%{$searchTerm}%")
                  ->orWhere('sku', 'like', "%{$searchTerm}%");
            });
        }

        // Category filter
        if (!empty($filters['category'])) {
            if (is_array($filters['category'])) {
                $query->whereIn('category_id', $filters['category']);
            } else {
                $query->where('category_id', $filters['category']);
            }
        }

        // Category slug filter
        if (!empty($filters['category_slug'])) {
            $query->whereHas('category', function (Builder $q) use ($filters) {
                $q->where('slug', $filters['category_slug']);
            });
        }

        // Price range filter
        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        // Size filter (check variants)
        if (!empty($filters['size'])) {
            $sizes = is_array($filters['size']) ? $filters['size'] : [$filters['size']];
            $query->whereHas('variants', function (Builder $q) use ($sizes) {
                $q->whereIn('size', $sizes)
                  ->where('quantity', '>', 0);
            });
        }

        // Color filter (check variants)
        if (!empty($filters['color'])) {
            $colors = is_array($filters['color']) ? $filters['color'] : [$filters['color']];
            $query->whereHas('variants', function (Builder $q) use ($colors) {
                $q->whereIn('color', $colors)
                  ->where('quantity', '>', 0);
            });
        }

        // In stock only filter
        if (!empty($filters['in_stock'])) {
            $query->where(function (Builder $q) {
                $q->where('quantity', '>', 0)
                  ->orWhereHas('variants', function (Builder $q) {
                      $q->where('quantity', '>', 0);
                  });
            });
        }

        // Featured products filter
        if (!empty($filters['featured'])) {
            $query->where('is_featured', true);
        }

        // New products filter
        if (!empty($filters['new'])) {
            $query->where('is_new', true);
        }

        // On sale filter (has compare_price)
        if (!empty($filters['on_sale'])) {
            $query->whereNotNull('compare_price')
                  ->whereColumn('compare_price', '>', 'price');
        }

        // Minimum rating filter
        if (!empty($filters['min_rating'])) {
            $minRating = $filters['min_rating'];
            $query->whereHas('reviews', function (Builder $q) use ($minRating) {
                $q->where('is_approved', true)
                  ->havingRaw('AVG(rating) >= ?', [$minRating]);
            });
        }

        // Sorting
        $sortBy = $filters['sort_by'] ?? 'latest';
        $this->applySorting($query, $sortBy);

        return $query->paginate($perPage);
    }

    /**
     * Apply sorting to query
     */
    protected function applySorting(Builder $query, string $sortBy): void
    {
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            case 'popular':
                // Sort by number of orders (requires aggregation)
                $query->withCount('orderItems')
                      ->orderBy('order_items_count', 'desc');
                break;

            case 'rating':
                // Sort by average rating
                $query->withAvg(['reviews' => function ($q) {
                    $q->where('is_approved', true);
                }], 'rating')
                ->orderBy('reviews_avg_rating', 'desc');
                break;

            case 'latest':
            default:
                $query->latest();
                break;
        }
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(int $limit = 8)
    {
        return Product::with(['category', 'images', 'reviews'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->inStock()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get new arrivals
     */
    public function getNewArrivals(int $limit = 8)
    {
        return Product::with(['category', 'images', 'reviews'])
            ->where('is_active', true)
            ->where('is_new', true)
            ->inStock()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get products on sale
     */
    public function getOnSaleProducts(int $limit = 8)
    {
        return Product::with(['category', 'images', 'reviews'])
            ->where('is_active', true)
            ->whereNotNull('compare_price')
            ->whereColumn('compare_price', '>', 'price')
            ->inStock()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get related products (same category, exclude current product)
     */
    public function getRelatedProducts(int $productId, int $limit = 4)
    {
        $product = Product::find($productId);

        if (!$product) {
            return collect([]);
        }

        return Product::with(['category', 'images', 'reviews'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $productId)
            ->inStock()
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    /**
     * Get available filter options for products
     */
    public function getAvailableFilters(?int $categoryId = null): array
    {
        $query = Product::where('is_active', true);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Get price range
        $priceRange = [
            'min' => $query->min('price') ?? 0,
            'max' => $query->max('price') ?? 0,
        ];

        // Get available sizes (from variants)
        $sizes = \App\Models\ProductVariant::whereHas('product', function (Builder $q) use ($categoryId) {
                $q->where('is_active', true);
                if ($categoryId) {
                    $q->where('category_id', $categoryId);
                }
            })
            ->where('quantity', '>', 0)
            ->distinct()
            ->pluck('size')
            ->sort()
            ->values()
            ->toArray();

        // Get available colors (from variants)
        $colors = \App\Models\ProductVariant::whereHas('product', function (Builder $q) use ($categoryId) {
                $q->where('is_active', true);
                if ($categoryId) {
                    $q->where('category_id', $categoryId);
                }
            })
            ->where('quantity', '>', 0)
            ->distinct()
            ->pluck('color')
            ->sort()
            ->values()
            ->toArray();

        return [
            'price_range' => $priceRange,
            'sizes' => $sizes,
            'colors' => $colors,
        ];
    }

    /**
     * Get search suggestions (autocomplete)
     */
    public function getSearchSuggestions(string $query, int $limit = 5): array
    {
        $products = Product::where('is_active', true)
            ->where(function (Builder $q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->select('id', 'name', 'slug', 'price')
            ->limit($limit)
            ->get();

        return $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->price,
                'url' => route('product.show', $product->slug),
            ];
        })->toArray();
    }
}
