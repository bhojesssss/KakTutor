<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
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
        // Tampilan pagination pakai gaya Bootstrap 5.
        Paginator::useBootstrapFive();

        // Deteksi query N+1 selama development: relasi yang di-load satu per satu di dalam
        // perulangan dicatat ke log (halaman tetap jalan, tidak dilempar error).
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation) {
            Log::warning('N+1 query: relasi ['.$relation.'] di-load satu per satu pada '.$model::class, [
                'url' => request()->fullUrl(),
            ]);
        });
    }
}
