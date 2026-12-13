<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.products.index')->with('error', 'Akses dialihkan ke panel Admin.')
                : redirect()->route('store.index')->with('error', 'Anda tidak memiliki hak akses Admin.');
        }

        return $next($request);
    }
}