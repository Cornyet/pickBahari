<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Hanya admin yang sudah login yang boleh membuka halaman /admin. */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('admin.login'));
        }
        // Login saja tidak cukup: akun harus ditandai sebagai admin.
        abort_unless(Auth::user()->is_admin && Auth::user()->warteg_id, 403, 'Akun admin belum terhubung ke cabang warteg.');

        return $next($request);
    }
}
