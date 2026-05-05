<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    // On force le nom de la table en français
    protected $table = 'clients';

    // Sécurité : on autorise uniquement ces champs à être remplis par un formulaire
    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'telephone',
    ];

    // Relation : Un client peut avoir plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}