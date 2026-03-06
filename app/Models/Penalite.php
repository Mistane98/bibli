<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalite extends Model
{
    use HasFactory;

    protected $fillable = [
        'emprunt_id',
        'user_id',
        'montant',
        'statut',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relation avec Emprunt
    public function emprunt()
    {
        return $this->belongsTo(Emprunt::class);
    }
}
