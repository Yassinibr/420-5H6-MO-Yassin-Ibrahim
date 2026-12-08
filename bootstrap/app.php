<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // La langue est lue dans la session : le middleware s'ajoute au groupe « web », après la session.
        $middleware->web(append: [
            \App\Http\Middleware\DefinirLangue::class,
        ]);

        // Alias utilisé dans les routes : ->middleware('role:gerant').
        $middleware->alias([
            'role' => \App\Http\Middleware\VerifierRole::class,
        ]);

        // « auth » envoie les visiteurs vers la connexion;
        // « guest » renvoie une personne déjà connectée vers Mon compte.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('compte'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Sous /api, les erreurs (401, 403, 404, 422, 429...) sont toujours en JSON,
        // même si le client oublie l'en-tête Accept: application/json.
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );

        // Messages courts et stables pour l'API : jamais de trace, de nom de classe ou de requête SQL,
        // même quand APP_DEBUG=true en développement.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => __('app.api.introuvable')], 404);
            }
        });
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => __('app.api.interdit')], 403);
            }
        });
    })->create();
