<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Eloquent\ProductRepository;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Eloquent\OrderRepository;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Contracts\PromotionRepositoryInterface;
use App\Repositories\Eloquent\PromotionRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, \App\Repositories\Mock\MockProductRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, \App\Repositories\Mock\MockOrderRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, \App\Repositories\Mock\MockCategoryRepository::class);
        $this->app->bind(PromotionRepositoryInterface::class, \App\Repositories\Mock\MockPromotionRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
