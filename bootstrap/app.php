<?php

use Elyerr\LaravelRuntime\App\Application;
use Illuminate\Foundation\Configuration\Exceptions;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
      //  Pages\App\Providers\ElyscopeServiceProvider::class,
      //  Pages\App\Providers\ModuleServiceProvider::class,
       // Pages\App\Providers\RouteServiceProvider::class
    ])
    ->withExceptions(function (Exceptions $exceptions) {
    })->create();
