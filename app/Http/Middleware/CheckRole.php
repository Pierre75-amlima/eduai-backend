<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Vérifie que l'utilisateur connecté a le bon rôle.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Vérifie si l'utilisateur est connecté
        if (!$request->user()) {
            return response()->json([
                'message' => 'Non authentifié.'
            ], 401);
        }

        // Vérifie si le rôle de l'utilisateur est dans la liste des rôles autorisés
        if (!in_array($request->user()->role, $roles)) {
            return response()->json([
                'message' => 'Accès refusé. Vous n\'avez pas les permissions nécessaires.'
            ], 403);
        }

        return $next($request);
    }
}