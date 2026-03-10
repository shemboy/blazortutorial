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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $path = storage_path('app/data/settings.txt');
        $default = ['quiz_start' => 1, 'quiz_end' => 200, 'quiz_enabled' => false];
        $settings = $default;
        if (file_exists($path)) {
            $settings = array_merge($default, json_decode(file_get_contents($path), true) ?: []);
        }
        \Illuminate\Support\Facades\View::share('settings', $settings);
    }
}
