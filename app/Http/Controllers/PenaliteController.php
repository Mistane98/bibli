<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penalite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PenaliteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Les étudiants voient uniquement leurs pénalités
        if ($user->role === 'etudiant') {
            $penalites = $user->Penalites::with('emprunt.livre')->latest()->get();
        } else {
            $penalites = Penalite::with('user','emprunt.livre')->latest()->get();
        }

        return view('penalites.index', compact('penalites'));
    }


    public function payer(Penalite $penalite)
    {
        
        // Vérifier que la pénalité n'est pas déjà payée
        if ($penalite->statut === 'paye') {
            return back()->with('error', 'Cette pénalité a déjà été payée.');
        }

        // Marquer la pénalité comme payée
        $penalite->update([
            'statut' => 'paye'
        ]);

        return back()->with('success', 'Pénalité payée avec succès.');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
