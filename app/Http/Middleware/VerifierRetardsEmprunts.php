<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Emprunt;
use App\Models\Penalite;

class VerifierRetardsEmprunts
{
    public function handle($request, Closure $next)
    {


        if (Auth::check()) {

            $empruntsEnRetard = Emprunt::whereNotIn('statut', ['retourne', 'en_attente'])
                ->where('date_retour_prevue', '<', now())
                ->get();

            foreach ($empruntsEnRetard as $emprunt) {

                // Si pénalité déjà payée → on ne touche plus
               if ($emprunt->penalite && $emprunt->penalite->statut === 'paye') {
                    continue;
                }
 
                $joursRetard = now()->diffInDays(\Carbon\Carbon::parse($emprunt->date_retour_prevue));

                $montant = $joursRetard * 5000; // exemple

                Penalite::updateOrCreate(
                    ['emprunt_id' => $emprunt->id],
                    [
                        'user_id' => $emprunt->user_id,
                        'montant' => $montant,
                        'statut' => 'non_paye'
                    ]
                );

                // 🔁 🔥 Mettre à jour le statut de l’emprunt
                if ($emprunt->statut !== 'en_retard') {
                    $emprunt->update([
                        'statut' => 'en_retard',
                    ]);
                }

               

            }
        }

        return $next($request);
    }
}
