<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->validateCsrfTokens(except: ['payment/*/ipn']);
        $middleware->redirectUsersTo(fn () => route('account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        // A file bigger than the server allows empties the whole form: say so instead of a blank error page.
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, Request $request) {
            $max = ini_get('post_max_size') ?: 'the server limit';

            return back()->with('error', "That file is too big for the server (limit {$max}). Nothing was saved. Use a smaller image (under 5 MB is plenty for a logo or banner).");
        });
        // Expired page (left open too long): send the admin back with a clear message.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && ! $request->expectsJson()) {
                return back()->with('error', 'The page had expired, so nothing was saved. Please make your changes again and save.');
            }
        });
    })->create();
