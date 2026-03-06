<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'isbn',
        'resume',
        'image',
        'nombre_exemplaires',
        'disponible',
    ];

    // Relation ManyToMany avec Auteur
    public function auteurs()
    {
        return $this->belongsToMany(Auteur::class, 'livre_auteur');
    }

    // Relation ManyToMany avec Category
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'categorie_livre');
    }

    // Relation OneToMany avec Emprunt
    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }
}
