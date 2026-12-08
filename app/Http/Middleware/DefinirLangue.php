<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applique à chaque requête la langue conservée dans la session.
 */
class DefinirLangue
{
    public const LANGUES = ['fr', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $langue = $request->session()->get('langue');

        if (in_array($langue, self::LANGUES, true)) {
            App::setLocale($langue);
        }

        return $next($request);
    }
}
