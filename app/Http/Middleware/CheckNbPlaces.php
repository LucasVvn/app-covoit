<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckNbPlaces
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $voitureId = $request->route('voiture');
        $voiture = \App\Models\Voiture::find($voitureId);

        if ($voiture && $voiture->nb_places >= 8) {
            return back()->with('bus_error', 'Visualisation des bus en cours');
        }

        return $next($request);
    }
}
