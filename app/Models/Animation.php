<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animation extends Model
{
    use HasFactory;

    protected $table = 'animations';

    protected $fillable = [
        'nom',
        'date_heure_debut',
        'date_heure_fin',
        'capacite_max',
        'couleur_defaut',
    ];

    // Relation polymorphique : Une animation peut recevoir plusieurs réservations
    public function reservations()
    {
        return $this->morphMany(Reservation::class, 'cible');
    }
}