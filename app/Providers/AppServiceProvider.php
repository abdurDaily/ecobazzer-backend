<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use Illuminate\Pagination\Paginator;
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
    
        view()->composer('layouts.frontendlayouts', function ($view) {
            return $view
            ->with('categories', Category::active()->get())
            ->with('cart', [
                'cartCount' => Cart::where('customer_id',auth('customer')->id() ?? 0)->count(),
                'cartTotal' => Cart::where('customer_id',auth('customer')->user()->id ?? 0)->get()
                ->sum(function ($cart){
                    return $cart->qty * ($cart->product->selling_price ?? $cart->product->price ?? 0);
                }),
            ]);
        });
        Paginator::useBootstrapFive();
    }
}
