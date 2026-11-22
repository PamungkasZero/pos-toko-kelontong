<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        Blade::directive('rupiah', function ($expression) {
            return "<?php echo rupiah($expression); ?>";
        });

        // View Composer Global untuk layouts.app:
        // Menyediakan $lowStockCount, $lowStockProducts, serta telemetry footer
        View::composer('layouts.app', function ($view) {
            try {
                $lowStockQuery = Product::query()->lowStock();
                $lowStockCount = $lowStockQuery->count();
                $lowStockProducts = $lowStockCount > 0
                    ? $lowStockQuery->limit(3)->pluck('name')->toArray()
                    : [];
            } catch (\Throwable) {
                $lowStockCount = 0;
                $lowStockProducts = [];
            }

            $startTime = defined('LARAVEL_START') ? LARAVEL_START : microtime(true);
            $responseTime = round((microtime(true) - $startTime) * 1000, 1);

            $viewData = $view->getData();
            $telemetrySource = $viewData['dataSource'] ?? 'Database';

            $view->with([
                'lowStockCount' => $lowStockCount,
                'lowStockProducts' => $lowStockProducts,
                'telemetryResponseTime' => $responseTime,
                'telemetrySource' => $telemetrySource,
            ]);
        });
    }
}
