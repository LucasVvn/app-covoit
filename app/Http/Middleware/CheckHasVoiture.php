<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckHasVoiture
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $employeId = $request->route('employe');
        $employe = \App\Models\Employe::find($employeId);

        if ($employe && $employe->voitures()->count() === 0) {
            return redirect()->route('voitures.create', ['employe_id' => $employe->id])
                ->with('error', 'Cet employé doit d\'abord avoir une voiture.');
        }

        return $next($request);
    }
}
