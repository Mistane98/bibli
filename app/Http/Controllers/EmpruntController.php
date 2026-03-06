<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Penalite;
use Illuminate\Support\Facades\Auth;


class EmpruntController extends Controller
{
    /**
     * Display a listing of the resource.
     */




     /* Demande d’emprunt (Lecteur) */
    public function demande(Livre $livre)
    {
        if (!$livre->disponible) {
            return back()->with('error', 'Livre indisponible');
        }

        $dejaEmprunte = Emprunt::where('livre_id', $livre->id)
        ->where('user_id', Auth::id())
        ->whereIn('statut', ['en_attente', 'en_cours', 'en_retard'])
        ->exists();

        if ($dejaEmprunte) {
            return back()->with('error', 'Ce livre fait déjà l’objet d’une demande ou d’un emprunt.');
        }


        Emprunt::create([
            'user_id' => Auth::user()->id,
            'livre_id' => $livre->id,
            'date_emprunt' => now(),
            'date_retour_prevue' => now()->addDays(3),           
            'statut' => 'en_attente'
        ]);

        return redirect()->route('emprunts.index')->with('success', 'Demande envoyée.');
    }



    public function index()
    {
        //
        $emprunts = Emprunt::with('livre')
            ->where('user_id', Auth::user()->id)
            ->orderByDesc('date_emprunt')
            ->get();


      

    return view('emprunts.index', compact('emprunts'));
    
    }

    public function demandes(Request $request)
    {
       $query = Emprunt::with(['user', 'livre'])->latest();

        // Filtre par statut (optionnel)
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $emprunts = $query->get();

        return view('emprunts.demandes', compact('emprunts'));
    }




    public function valider(Emprunt $emprunt)
    {
        $livre = $emprunt->livre;

    
        if ($emprunt->statut !== 'en_attente') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        if ($livre->nombre_exemplaires <= 0) {
            return back()->with('error', 'Aucun exemplaire disponible.');
        }

    
        $emprunt->update([
            'statut' => 'en_cours',
            'date_emprunt' => now(),
            'date_retour_prevue' => now()->addDays(3),
        ]);

        // Mise à jour du livre
        $livre->decrement('nombre_exemplaires');
        $livre->update([
            'disponible' => $livre->nombre_exemplaires > 0
        ]);

        return back()->with('success', 'Emprunt validé avec succès.');
    }


    public function rejeter(Emprunt $emprunt)
    {
        if ($emprunt->statut !== 'en_attente') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $emprunt->update([
            'statut' => 'rejeter'
        ]);

        
        return back()->with('success', 'Emprunt validé avec succès.');
    }


    public function retourner(Emprunt $emprunt)
{
    // Vérifier que l'emprunt n'est pas déjà retourné
    if($emprunt->statut === 'retourne') {
        return back()->with('error', 'Ce livre a déjà été retourné.');
    }

   //  Vérifier si une pénalité est impayée
    if ($emprunt->penalite && $emprunt->penalite->statut === 'non_paye') {
        return back()->with('error', "Retour impossible : pénalité de {$emprunt->penalite->montant} GNF impayée.");
    }

    $emprunt->update([
        'statut' => 'retourne',
        'date_retour_effective' => now(),
    ]);

    // Rendre le livre disponible
    $livre = $emprunt->livre;
    $livre->increment('nombre_exemplaires'); // +1 exemplaire
    $livre->update([
        'disponible' => $livre->nombre_exemplaires > 0, // disponible si au moins 1 exemplaire
    ]);

    return back()->with('success', 'Le livre a été marqué comme retourné.');
}








    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
