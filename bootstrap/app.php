<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Situs berada di belakang proxy Cloudflare: percayai header X-Forwarded-* HANYA dari IP Cloudflare,
        // supaya request()->ip() (dipakai pembatas percobaan & log) berisi IP asli pengunjung.
        // Sumber: https://www.cloudflare.com/ips-v4 dan https://www.cloudflare.com/ips-v6
        $middleware->trustProxies(at: [
            '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
            '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
            '162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
            '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
            '2a06:98c0::/29', '2c0f:f248::/32',
        ]);

        $middleware->alias(['operator.restrict' => \App\Http\Middleware\RestrictOperator::class]);

        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Formulir publik dibiarkan terbuka terlalu lama (sesi/CSRF kedaluwarsa, HTTP 419):
        // kembali ke formulir dengan isian utuh, bukan halaman "Page Expired".
        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if ($exception->getStatusCode() !== 419 || $request->expectsJson() || ! $request->is('daftar/*', 'und-*')) {
                return null;
            }

            $lang = $request->query('lang', $request->input('lang')) === 'en' ? 'en' : 'id';

            return back()
                ->withInput($request->except(['_token', 'form_token', 'fax_number']))
                ->withErrors(['form_token' => __('form.session_expired', [], $lang)]);
        });
    })->create();
