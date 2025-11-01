<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
<<<<<<< HEAD
     */
    public function register(): void
    {
        // Registrasi UserService
=======
     *
     * @return void
     */
    public function register()
    {
        // Register UserService sebagai singleton
        // Singleton artinya 1 instance untuk seluruh aplikasi
>>>>>>> 4c9f756 (initial project)
        $this->app->singleton(UserService::class, function ($app) {
            return new UserService();
        });
    }

    /**
     * Bootstrap any application services.
<<<<<<< HEAD
     */
    public function boot(): void
    {
        //
    }
}
=======
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
>>>>>>> 4c9f756 (initial project)
