<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\PenaliteController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin');
    })->name('admin');
});

Route::middleware(['auth', 'role:bibliothecaire'])->group(function () {
    Route::get('/bibliothecaire', function () {
        return 'salut bibliothecaire bienvenue';
    })->name('bibliothecaire');
});

Route::middleware(['auth', 'role:etudiant'])->group(function () {
    Route::get('/etudiant', function () {
        return 'salut etudiant';
    })->name('etudiant');
});



/* =======================
   LIVRES
======================= */

// Lecture (admin, bibliothécaire, étudiant)
Route::middleware(['auth', 'role:admin,bibliothecaire,etudiant'])->group(function () {
    Route::get('livres', [LivreController::class, 'index'])->name('livres.index');
});

// Création & modification (admin + bibliothécaire)
Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    Route::get('livres/create', [LivreController::class, 'create'])->name('livres.create');
    Route::post('livres', [LivreController::class, 'store'])->name('livres.store');
    Route::get('livres/{livre}/edit', [LivreController::class, 'edit'])->name('livres.edit');
    Route::put('livres/{livre}', [LivreController::class, 'update'])->name('livres.update');
});

Route::middleware(['auth', 'role:admin,bibliothecaire,etudiant'])->group(function () {
    Route::get('livres/{livre}', [LivreController::class, 'show'])
        ->name('livres.show');
});

// Suppression (admin uniquement)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('livres/{livre}', [LivreController::class, 'destroy'])
        ->name('livres.destroy');
});



// Création & modification (admin + bibliothécaire)
Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    Route::get('auteurs', [AuteurController::class, 'index'])->name('auteurs.index');
    Route::get('auteurs/create', [AuteurController::class, 'create'])->name('auteurs.create');
    Route::post('auteurs', [AuteurController::class, 'store'])->name('auteurs.store');
    Route::get('auteurs/{auteur}/edit', [AuteurController::class, 'edit'])->name('auteurs.edit');
    Route::put('auteurs/{auteur}', [AuteurController::class, 'update'])->name('auteurs.update');
    Route::get('auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');

});

// Suppression (admin uniquement)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('auteurs/{auteur}', [AuteurController::class, 'destroy'])->name('auteurs.destroy');
});



/// Création & modification (admin + bibliothécaire) — routes statiques en premier
Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    Route::get('categories', [CategorieController::class, 'index'])->name('categories.index');
    Route::get('categories/create', [CategorieController::class, 'create'])->name('categories.create');
    Route::post('categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::get('categories/{categorie}/edit', [CategorieController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
});

// Suppression (admin uniquement) — avant la dynamique
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');
});

// Lecture (admin + bibliothécaire) — route dynamique à la fin
Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    Route::get('categories/{categorie}', [CategorieController::class, 'show'])->name('categories.show');
});









Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);

});

Route::middleware(['auth', 'role:bibliothecaire,admin'])->group(function () {
    Route::resource('emprunts', EmpruntController::class);
    Route::resource('penalites', PenaliteController::class);
});

Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    Route::post('penalites/{penalite}/payer', [PenaliteController::class, 'payer'])
    ->name('penalites.payer');
});

// // Route pour payer une pénalité
// Route::post('penalites/{penalite}/payer', [PenaliteController::class, 'payer'])
//     ->name('penalites.payer')
//     ->middleware(['auth', 'role:bibliothecaire,admin']);
// Route::middleware(['auth', 'role:etudiant'])->group(function () {
//     Route::resource('emprunts', EmpruntController::class)->only(['index', 'show']);
// });



// Routes protégées par authentification
// Route::middleware(['auth'])->group(function () {

    // // Users (admin uniquement)
    // Route::resource('users', UserController::class)->middleware('role:admin');

    // // Livres, Auteurs, Catégories, Emprunts, Pénalités (admin + bibliothécaire)
    // // Admin (full access)
    // Route::resource('livres', LivreController::class)->middleware('role:admin');

// // Bibliothécaire (tout sauf delete)
//     Route::resource('livres', LivreController::class)
//         ->except(['destroy'])
//         ->middleware('role:bibliothecaire');
// // Étudiant (lecture seule)
//     Route::resource('livres', LivreController::class)
//         ->only(['index', 'show'])
//         ->middleware('role:etudiant');


    // Route::resource('auteurs', AuteurController::class)->middleware('role:admin');
    
    // Route::resource('auteurs', AuteurController::class)
    //     ->except(['destroy'])
    //     ->middleware('role:bibliothecaire');
    
    // Route::resource('categories', CategorieController::class)->middleware('role:admin');
    // Route::resource('categories', CategorieController::class)
    //     ->except(['destroy'])
    //     ->middleware('role:bibliothecaire');

    // Route::resource('emprunts', EmpruntController::class)->middleware('role:admin,bibliothecaire,etudiant');
    // Route::resource('penalites', PenaliteController::class)->middleware('role:admin,bibliothecaire');

// });

Route::middleware(['auth'])->group(function () {
    Route::post('/livres/{livre}', [EmpruntController::class, 'demande'])
        ->name('livres.demande');

    Route::patch('/emprunts/{emprunt}/valider', [EmpruntController::class, 'valider'])
        ->name('emprunts.valider');

    Route::patch('/emprunts/{emprunt}/rejeter', [EmpruntController::class, 'rejeter'])
        ->name('emprunts.rejeter');

    Route::get('/emprunts', [EmpruntController::class, 'index'])
        ->name('emprunts.index');

    
    // Route::get('/emprunts/demande', [EmpruntController::class, 'listDemandes'])
    //     ->name('emprunts.demande');


    

});



Route::middleware(['auth'])->group(function () {

    // Étudiant : ses demandes
    Route::get('/mes-emprunts', [EmpruntController::class, 'index'])
        ->name('emprunts.index');

    // Admin + bibliothécaire : toutes les demandes
    Route::get('/demandes-emprunts', [EmpruntController::class, 'demandes'])
        ->middleware('role:admin,bibliothecaire')
        ->name('emprunts.demandes');

});


Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    
    Route::patch('/emprunts/{emprunt}/retourner', [EmpruntController::class, 'retourner'])
        ->name('emprunts.retourner');
});






require __DIR__.'/auth.php';
