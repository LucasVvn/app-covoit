<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCampus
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

        if ($employe && $employe->campuses()->count() === 0) {
            return redirect()->route('employes.index')
                ->with('error', 'L\'employé n\'est rattaché à aucun campus.');
        }

        return $next($request);
    }
}
