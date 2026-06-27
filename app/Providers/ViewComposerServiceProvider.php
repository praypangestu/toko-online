<?php

namespace App\Providers;

use App\Models\Cart; // Import model Cart
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Import Facade View
use Illuminate\Support\Facades\Auth; // Import Facade Auth

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // --- KOREKSI DI SINI ---
        // Ubah 'auth.includes.navbar' menjadi 'includes.navbar'
        // Karena file navbar.blade.php ada di folder resources/views/includes
        View::composer(['layouts.dashboard', 'includes.navbar'], function ($view) {
            if (Auth::check()) {
                $carts = Cart::where('users_id', Auth::user()->id)->count();
            } else {
                $carts = 0;
            }
            $view->with('carts', $carts);
        });
        // --- AKHIR KOREKSI ---
    }
}
