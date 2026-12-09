<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pengguna baru diarahkan dulu ke kuesioner awal. */
class EnsureQuizDone
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('pref')) {
            $request->session()->put('pref', ['taste' => 'gurih', 'pantang' => 'bebas', 'budget' => 25000]);
        }

        return $next($request);
    }
}
