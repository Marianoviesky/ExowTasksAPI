<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // On vérifie si l'utilisateur connecté est un manager ou pas
        if(!$request->user() || $request->user()->role !=='manager'){
            // si ce n'est as le cas on retourne une erreur 403 , access denied
            return response()->json([
                'message'=>'Accès réfusé.Action réservée uniquement au manager'
            ],403);
        }
        return $next($request);
    }
}
