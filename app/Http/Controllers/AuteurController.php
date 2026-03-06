<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
    // Affiche la liste des auteurs
    public function index()
    {
        $auteurs = Auteur::all();
        return view('auteurs.index', compact('auteurs'));
    }

    // Formulaire pour créer un auteur
    public function create()
    {
        return view('auteurs.create');
    }

    // Enregistre un nouvel auteur
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Auteur::create([
            'nom' => $request->nom,
            'biographie' => $request->biographie ?? null,
        ]);

        return redirect()->route('auteurs.index')->with('success', 'Auteur créé avec succès.');
    }

    // Affiche les détails d’un auteur
    public function show(Auteur $auteur)
    {
        return view('auteurs.show', compact('auteur'));
    }

    // Formulaire pour modifier un auteur
    public function edit(Auteur $auteur)
    {
        return view('auteurs.edit', compact('auteur'));
    }

    // Met à jour un auteur
    public function update(Request $request, Auteur $auteur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $auteur->update([
            'nom' => $request->nom,
            'biographie' => $request->biographie ?? null,
        ]);

        return redirect()->route('auteurs.index')->with('success', 'Auteur mis à jour avec succès.');
    }

    // Supprime un auteur
    public function destroy(Auteur $auteur)
    {
        $auteur->delete();

        return redirect()->route('auteurs.index')->with('success', 'Auteur supprimé avec succès.');
    }
}
