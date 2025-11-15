<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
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
    public function boot()
    {
        View::composer('*', function ($view) {
            $cartCount = 0;
            $cartItems = [];

            if (Auth::check()) {
                $cartCount = Cart::where('user_id', Auth::id())->count();

                $cartItems = Cart::where('user_id', Auth::id())
                    ->with('product') 
                    ->get();
            }

            $view->with('cartCount', $cartCount)
                ->with('cartItems', $cartItems);
        });
    }
}
