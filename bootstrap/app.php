<?php

use App\Http\Middleware\EnsureRoleSelected;
use App\Http\Middleware\ApplyUserSettings;
use App\Http\Middleware\EnsureModulePermission;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\LocalizeChrome;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [SetLocale::class, LocalizeChrome::class]);
        $middleware->alias([
            'role.selected' => EnsureRoleSelected::class,
            'module.permission' => EnsureModulePermission::class,
            'user.settings' => ApplyUserSettings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Error responses bypass web middleware post-processing, so run the
        // locale + chrome localization manually for the 404 page: /en/*
        // must render the English chrome, Arabic paths stay Arabic.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if (!$request->expectsJson() && $request->segment(1) === 'en') {
                \Illuminate\Support\Facades\App::setLocale('en');
                $response = response()->view('errors.404', [], 404);
                $response->headers->set('Content-Type', 'text/html; charset=UTF-8');
                return (new LocalizeChrome())->handle($request, fn () => $response);
            }
        });
    })->create();