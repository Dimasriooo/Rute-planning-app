<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e) {
            header('Content-Type: text/plain');
            echo "=== ORIGINAL CRASH ERROR ===\n";
            echo "Message: " . $e->getMessage() . "\n";
            echo "File: " . $e->getFile() . " on line " . $e->getLine() . "\n\n";
            echo "Trace:\n" . $e->getTraceAsString() . "\n";
            exit(1);
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();

// Override configuration dynamically when running on Vercel Serverless
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $storagePath = '/tmp/storage';
    
    // Create folders in writable temp space if they don't exist
    foreach (['', '/framework', '/framework/views', '/framework/sessions', '/framework/cache', '/logs'] as $dir) {
        $path = $storagePath . $dir;
        if (!is_dir($path)) {
            @mkdir($path, 0755, true);
        }
    }
    
    $app->useStoragePath($storagePath);

    // Force serverless friendly env values
    $_ENV['SESSION_DRIVER'] = 'cookie';
    $_ENV['LOG_CHANNEL'] = 'stderr';
    $_ENV['CACHE_STORE'] = 'array';
}

return $app;
