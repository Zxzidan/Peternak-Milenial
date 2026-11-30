<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

if (! function_exists('mb_strimwidth')) {
    function mb_strimwidth(string $string, int $start, int $width, string $trimmarker = '', ?string $encoding = null): string
    {
        $encoding = $encoding ?? 'UTF-8';
        $strWidth = function_exists('mb_strwidth') ? mb_strwidth($string, $encoding) : strlen($string);
        if ($strWidth <= $width) {
            return $string;
        }

        $markerWidth = function_exists('mb_strwidth') ? mb_strwidth($trimmarker, $encoding) : strlen($trimmarker);
        $targetWidth = max(0, $width - $markerWidth);

        $result = '';
        $currentWidth = 0;
        $len = function_exists('mb_strlen') ? mb_strlen($string, $encoding) : strlen($string);

        for ($i = $start; $i < $len; $i++) {
            $char = function_exists('mb_substr') ? mb_substr($string, $i, 1, $encoding) : substr($string, $i, 1);
            $charWidth = function_exists('mb_strwidth') ? mb_strwidth($char, $encoding) : 1;
            if ($currentWidth + $charWidth > $targetWidth) {
                break;
            }
            $result .= $char;
            $currentWidth += $charWidth;
        }

        return $result.$trimmarker;
    }
}

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

if ($storagePath = (getenv('APP_STORAGE') ?: ($_ENV['APP_STORAGE'] ?? null))) {
    $app->useStoragePath($storagePath);
}

return $app;
