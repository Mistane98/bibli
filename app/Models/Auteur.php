<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'biographie'];

    // Relation avec les livres (ManyToMany)
    public function livres()
    {
        return $this->belongsToMany(Livre::class, 'livre_auteur');
    }
}
