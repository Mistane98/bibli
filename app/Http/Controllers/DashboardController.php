<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\User;
use App\Models\Penalite;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ================= ADMIN / BIBLIOTHECAIRE =================
        if (in_array($user->role, ['admin', 'bibliothecaire'])) {

            $stats = [
                'livres' => Livre::count(),
                'users' => User::count(),
                'emprunts' => Emprunt::count(),
                'retards' => Emprunt::where('statut','en_retard')->count(),
                'penalites' => Penalite::where('statut','non_paye')->sum('montant'),
            ];

            // 📚 Livre le plus emprunté
            $livrePlus = Emprunt::select('livre_id', DB::raw('count(*) as total'))
                ->groupBy('livre_id')
                ->orderByDesc('total')
                ->with('livre')
                ->first();

            // 👤 Étudiant qui emprunte le plus
            $topUser = Emprunt::select('user_id', DB::raw('count(*) as total'))
                ->groupBy('user_id')
                ->orderByDesc('total')
                ->with('user')
                ->first();

            $emprunts = Emprunt::with('user','livre')
                ->latest()
                ->take(5)
                ->get();
                
        }

        // ================= ETUDIANT =================
        else {

            $stats = [
                'mes_emprunts' => Emprunt::where('user_id',$user->id)->count(),
                'mes_retards' => Emprunt::where('user_id',$user->id)
                    ->where('statut','en_retard')->count(),
                'mes_penalites' => Penalite::where('user_id',$user->id)
                    ->where('statut','non_paye')
                    ->sum('montant'),
            ];

            $livrePlus = null;
            $topUser = null;

            $emprunts = Emprunt::with('livre')
                ->where('user_id',$user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'stats',
            'emprunts',
            'livrePlus',
            'topUser'
        ));
    }
}
