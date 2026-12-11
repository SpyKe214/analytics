<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layout', function ($view) {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            $view->with('cartCount', $user ? $user->cartCount() : 0);
        });
    }
}
