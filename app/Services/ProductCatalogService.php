<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class ProductCatalogService
{
    /**
     * Cache key for the POS products catalog.
     */
    public const CACHE_KEY = 'pos:products:catalog';

    /**
     * Cache Time-To-Live in seconds (10 minutes).
     */
    public const CACHE_TTL = 600;

    /**
     * Retrieve the products catalog using Cache::remember and accurately detect
     * whether the data originated from Redis cache or the database.
     *
     * @return array{products: Collection, source: string}
     */
    public function getCatalog(): array
    {
        $fromCache = true;

        try {
            $products = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () use (&$fromCache) {
                $fromCache = false;

                return Product::query()
                    ->orderBy('name')
                    ->get();
            });

            return [
                'products' => $products,
                'source' => $fromCache ? 'Redis cache' : 'Database',
            ];
        } catch (\Throwable) {
            // Safe fallback if Redis driver is unreachable or connection fails
            try {
                $products = Product::query()
                    ->orderBy('name')
                    ->get();
            } catch (\Throwable) {
                $products = new Collection();
            }

            return [
                'products' => $products,
                'source' => 'Database',
            ];
        }
    }

    /**
     * Invalidate the catalog cache safely without leaking credentials.
     */
    public function invalidateCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
            // Fail safely if cache/redis is down
        }
    }
}
