<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se o utilizador está autenticado
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Verificar se é administrador
        if ($request->user()->role !== 'admin') {
            abort(403, 'Não tem autorização para aceder a esta página.');
        }

        return $next($request);
    }
}
