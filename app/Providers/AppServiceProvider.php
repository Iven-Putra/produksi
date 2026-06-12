<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\Contracts\ProductionRepositoryInterface::class,
            \App\Repositories\Eloquent\ProductionRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\RawMaterialRepositoryInterface::class,
            \App\Repositories\Eloquent\RawMaterialRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Audit Observers
        $models = [
            \App\Models\Category::class,
            \App\Models\Product::class,
            \App\Models\Supplier::class,
            \App\Models\RawMaterial::class,
            \App\Models\Recipe::class,
            \App\Models\Purchase::class,
            \App\Models\PurchaseItem::class,
            \App\Models\StockOpname::class,
            \App\Models\Production::class,
            \App\Models\WorkOrder::class,
            \App\Models\QualityControl::class,
            \App\Models\ProductInventory::class,
            \App\Models\Customer::class,
            \App\Models\Sales::class,
            \App\Models\SalesItem::class,
        ];

        foreach ($models as $model) {
            $model::observe(\App\Observers\AuditObserver::class);
        }

        // Register Event Listeners
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\ProductionCompleted::class,
            \App\Listeners\NotifyOwnerOfCompletion::class
        );
    }
}
