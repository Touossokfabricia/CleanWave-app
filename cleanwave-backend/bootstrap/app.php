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
    ->withMiddleware(function (Middleware $middleware) {
        
        // ===== MIDDLEWARE GLOBAL =====
         $middleware->web([
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
         $middleware->api([
            \Illuminate\Http\Middleware\HandleCors::class, 
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
        $middleware->append(\App\Http\Middleware\CorsMiddleware::class);
        // Ces middlewares s'appliquent à toutes les requêtes
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // ===== ALIAS DE MIDDLEWARES =====
        // Ici on définit nos middlewares personnalisés
        $middleware->alias([
            
            'admin' => \App\Http\Middleware\CheckAdmin::class,

            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            // Tu peux ajouter d'autres alias ici plus tard
            // 'collecteur' => CollecteurMiddleware::class,
        ]);

        

        // ===== MIDDLEWARE CORS (important pour React) =====
      
       // ===== CONFIGURATION CORS DIRECTE =====
        // Autoriser React à communiquer avec Laravel
        $middleware->validateCsrfTokens(except: [
            'api/*',// Désactiver CSRF pour les routes API
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Configuration des exceptions (tu peux laisser vide pour l'instant)
    })->create();

/*
EXPLICATION POUR LARAVEL 11 :

1. PLUS DE KERNEL.PHP :
   - Tout se configure maintenant dans bootstrap/app.php
   - Plus simple et plus moderne !

2. withMiddleware() :
   - C'est ici qu'on enregistre nos middlewares personnalisés
   - $middleware->alias() remplace l'ancien $middlewareAliases

3. SANCTUM :
   - EnsureFrontendRequestsAreStateful : permet à ton React de s'authentifier
   - Obligatoire pour que les tokens Sanctum fonctionnent

4. withRouting() :
   - Définit où sont tes fichiers de routes
   - api: correspond à routes/api.php

C'est plus propre qu'avant, non ? 😊
*/