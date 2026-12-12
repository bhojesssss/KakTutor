<?php

use App\Http\Middleware\EnsureTutorApproved;
use App\Http\Middleware\ExpireOverdueBookings;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Di hosting seperti Railway, HTTPS diterima oleh proxy lalu diteruskan ke app lewat HTTP.
        // Percayai header X-Forwarded-* dari proxy supaya asset() & url() tetap memakai https://
        // (tanpa ini CSS/JS diblokir browser sebagai mixed content).
        $middleware->trustProxies(at: '*');

        // Bahasa diatur di setiap request web.
        $middleware->web(append: [
            SetLocale::class,
            ExpireOverdueBookings::class,
        ]);

        // Bahasa harus sudah diatur sebelum route-model binding, supaya halaman 404
        // (mis. /tutors/99999) tampil dalam bahasa pilihan user.
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\SubstituteBindings::class,
            prepend: SetLocale::class,
        );

        // Alias middleware custom.
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'tutor.approved' => EnsureTutorApproved::class,
        ]);

        // Tamu yang buka halaman khusus login diarahkan ke form login,
        // user yang sudah login diarahkan ke dashboard sesuai role.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Form dikirim setelah sesi kedaluwarsa (419): kembalikan ke form dengan isian & pesan,
        // bukan halaman error. Kata sandi dan file tidak ikut dikembalikan.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() !== 419 || $request->isMethod('GET') || $request->expectsJson()) {
                return $response;
            }

            // Middleware bahasa belum sempat jalan saat token CSRF ditolak.
            $locale = $request->hasSession() ? $request->session()->get('locale') : null;
            if (array_key_exists((string) $locale, config('app.supported_locales'))) {
                app()->setLocale($locale);
            }

            return back()
                ->withInput(Arr::except($request->input(), ['_token', '_method', 'password', 'password_confirmation', 'current_password']))
                ->with('warning', __('app.errors.expired_form'));
        });
    })->create();
