<?php

namespace App\Services;

use App\Models\Product;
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
     * Retrieve the products catalog as a pure plain PHP array (safe for Laravel 13
     * cache serialization) and accurately detect whether data came from Redis or Database.
     *
     * @return array{products: array<int, array{id: int, code: string, name: string, price: int, stock: int}>, source: string}
     */
    public function getCatalog(): array
    {
        $fromCache = true;

        try {
            /** @var array<int, array{id: int, code: string, name: string, price: int, stock: int}> $products */
            $products = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () use (&$fromCache) {
                $fromCache = false;

                return Product::query()
                    ->orderBy('name')
                    ->get()
                    ->map(fn (Product $p) => [
                        'id' => (int) $p->id,
                        'code' => (string) $p->code,
                        'name' => (string) $p->name,
                        'price' => (int) $p->price,
                        'stock' => (int) $p->stock,
                    ])
                    ->values()
                    ->all();
            });

            return [
                'products' => $products,
                'source' => $fromCache ? ucfirst((string) config('cache.default')).' cache' : 'Database',
            ];
        } catch (\Throwable) {
            // Safe fallback if Redis driver is unreachable or connection fails
            try {
                $products = Product::query()
                    ->orderBy('name')
                    ->get()
                    ->map(fn (Product $p) => [
                        'id' => (int) $p->id,
                        'code' => (string) $p->code,
                        'name' => (string) $p->name,
                        'price' => (int) $p->price,
                        'stock' => (int) $p->stock,
                    ])
                    ->values()
                    ->all();
            } catch (\Throwable) {
                $products = [];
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
