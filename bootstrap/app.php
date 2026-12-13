<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware khusus (Pertemuan 7): dipakai di routes sebagai 'role:admin,karyawan'
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Pengunjung yang belum login diarahkan ke halaman login admin
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Pengguna yang sudah login & membuka halaman login diarahkan ke dashboard
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
