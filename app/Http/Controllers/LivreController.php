<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Category;
use App\Models\Auteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class LivreController extends Controller
{
    /**
     * Affiche la liste des livres.
     */
    // use Illuminate\Http\Request;

public function index(Request $request)
{
    $categories = Category::all();
    $auteurs = Auteur::all();

    $livres = Livre::with(['auteurs', 'categories'])
        // Recherche par titre
        ->when($request->titre, function ($query) use ($request) {
            $query->where('titre', 'like', '%' . $request->titre . '%');
        })

        // Filtre par catégories (many-to-many)
        ->when($request->categories, function ($query) use ($request) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->whereIn('categories.id', $request->categories);
            });
        })

        //  Filtre par auteurs
        ->when($request->auteurs, function ($query) use ($request) {
            $query->whereHas('auteurs', function ($q) use ($request) {
                $q->whereIn('auteurs.id', $request->auteurs);
            });
        })

        ->get();

    return view('livres.index', compact('livres', 'categories', 'auteurs'));
}


    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        $categories = Category::all();
        $auteurs = Auteur::all();
        return view('livres.create', compact('categories', 'auteurs'));
    }

    /**
     * Stocke un nouveau livre.
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'titre' => 'required|string|max:255',
        'isbn' => 'required|string|max:255|unique:livres,isbn',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'resume' => 'nullable|string',
        'nombre_exemplaires' => 'required|integer|min:0',
        'categories' => 'required|array|min:1',
        'categories.*' => 'exists:categories,id',
        'auteurs' => 'required|array|min:1',
        'auteurs.*' => 'exists:auteurs,id',


        
    ]);

    // Gestion de l'image
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('livres', 'public');
    }

    // Disponible automatique selon le nombre d'exemplaires
    $data['disponible'] = $data['nombre_exemplaires'] > 0;
    
    // Création du livre
    $livre = Livre::create([
        'titre' => $data['titre'],
        'isbn' => $data['isbn'],
        'resume' => $data['resume'] ?? null,
        'image' => $data['image'] ?? null,
        'nombre_exemplaires' => $data['nombre_exemplaires'] ?? null,
        'disponible' => $data['disponible'] ?? false,
    ]);

    // Relations many-to-many
    $livre->categories()->sync($data['categories']);
    $livre->auteurs()->sync($data['auteurs']);

    return redirect()->route('livres.index')
        ->with('success', 'Livre créé avec succès !');
}


    /**
     * Affiche le formulaire d'édition.
     */
    public function edit(Livre $livre)
    {
        $categories = Category::all();
        $auteurs = Auteur::all();
        $livre->load(['categories', 'auteurs']); // Charger relations pour cocher les checkbox
        return view('livres.create', compact('livre', 'categories', 'auteurs'));
    }

    /**
     * Met à jour un livre existant.
     */
  public function update(Request $request, Livre $livre)
{
    $data = $request->validate([
        'titre' => 'required|string|max:255',
        'isbn' => 'required|string|max:255|unique:livres,isbn,' . $livre->id,
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'resume' => 'nullable|string',
        'nombre_exemplaires' => 'required|integer|min:0',
        'categories' => 'required|array|min:1',
        'categories.*' => 'exists:categories,id',
        'auteurs' => 'required|array|min:1',
        'auteurs.*' => 'exists:auteurs,id',
    ]);

    // Gestion de l'image
    if ($request->hasFile('image')) {

        // Supprimer l'ancienne image
        if ($livre->image) {
            Storage::disk('public')->delete($livre->image);
        }

        $data['image'] = $request->file('image')->store('livres', 'public');
    }

    // Mise à jour du livre
    $livre->update([
        'titre' => $data['titre'],
        'isbn' => $data['isbn'],
        'resume' => $data['resume'] ?? null,
        'image' => $data['image'] ?? $livre->image,
        'nombre_exemplaires' => $data['nombre_exemplaires'],
        'disponible' => $data['nombre_exemplaires'] > 0,
    ]);

    // Relations many-to-many
    $livre->categories()->sync($data['categories']);
    $livre->auteurs()->sync($data['auteurs']);

    return redirect()->route('livres.index')
        ->with('success', 'Livre mis à jour avec succès !');
}


    /**
     * Affiche les détails d'un livre.
     */
    public function show(Livre $livre)
    {
        $livre->load(['categories', 'auteurs']);
        return view('livres.show', compact('livre'));
    }

    /**
     * Supprime un livre.
     */
    public function destroy(Livre $livre)
    {

        // Supprimer l'image du disque si elle existe
        if ($livre->image && Storage::disk('public')->exists($livre->image)) {
            Storage::disk('public')->delete($livre->image);
        }
        
        $livre->delete();
        return redirect()->route('livres.index')->with('success', 'Livre supprimé avec succès !');
    }
}
