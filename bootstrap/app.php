<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->preventRequestForgery(except: [
            '/categories',
            'categories/*',
            '/sub-categories',
            'sub-categories/*',
            '/products',
            'products/*',
            '/attributes',
            'attributes/*',
            '/attribute-values',
            'attribute-values/*',
            '/prodcuts',
            'products/*',
            '/product-variants',
            'product-variants/*',
            '/variant-values',
            'variant-values/*',
            '/carts',
            'carts/*',
            '/orders',
            'orders/*',
            '/order-items',
            'order-items/*',
            '/payment/pay',
            '/payment/success',
            '/payment/cancel',
            '/payment/fail',
            '/payment/ipn',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
