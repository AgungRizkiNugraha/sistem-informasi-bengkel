<?php

namespace App\Providers;

use App\Models\Sparepart;
use App\Observers\SparepartObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Sparepart::observe(SparepartObserver::class);
    }
}
