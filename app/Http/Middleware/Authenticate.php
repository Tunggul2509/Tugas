<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request): ?string
    {
        // Arahkan ke halaman login jika belum login
        if (! $request->expectsJson()) {
            return route('admin.login'); // ubah sesuai kebutuhan, misal route('login')
        }

        return null;
    }
}
