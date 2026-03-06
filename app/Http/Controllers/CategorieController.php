<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    // Afficher toutes les catégories
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('categories.create');
    }

    // Enregistrer une nouvelle catégorie
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255|unique:categories,libelle',
        ]);

        Category::create([
            'libelle' => $request->libelle,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès !');
    }

    // Afficher une catégorie
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    // Formulaire d’édition
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Mettre à jour
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'libelle' => 'required|string|max:255|unique:categories,libelle,' . $category->id,
        ]);

        $category->update([
            'libelle' => $request->libelle,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie mise à jour avec succès !');
    }

    // Supprimer
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès !');
    }
}
