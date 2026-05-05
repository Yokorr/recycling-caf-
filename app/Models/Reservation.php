<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservations';

    protected $fillable = [
        'client_id',
        'statut',
        'nombre_personnes',
        'date_heure_debut',
        'cible_type',
        'cible_id',
        'couleur_personnalisee',
    ];

    // Relation : Une réservation appartient à un seul client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation polymorphique : La cible (Table classique ou Animation)
    public function cible()
    {
        return $this->morphTo();
    }
}