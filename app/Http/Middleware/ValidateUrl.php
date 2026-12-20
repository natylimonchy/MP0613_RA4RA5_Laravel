<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Comprueba que la URL de la imagen sea válida
     */
    public function handle(Request $request, Closure $next): Response
    {
        $url = $request->input('img_url');

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect('/')
                ->withErrors('La URL de la imagen no es correcta')
                ->withInput();
        }

        return $next($request);
    }
}