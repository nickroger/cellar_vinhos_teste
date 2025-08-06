<?php

namespace App\Providers;

use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Repositories\TicketEloquentORM;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\CategoryEloquentORM;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(\L5Swagger\L5SwaggerServiceProvider::class);
        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryEloquentORM::class
        );

        $this->app->bind(
            TicketRepositoryInterface::class,
            TicketEloquentORM::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
