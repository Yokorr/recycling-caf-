<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette requête.
     */
    public function authorize(): bool
    {
        // On retourne true car la réservation invité est ouverte à tous
        return true; 
    }

    /**
     * Les règles de validation strictes.
     */
    public function rules(): array
    {
        return [
            'prenom' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-]+$/'], // Uniquement des lettres, espaces et tirets
            'nom' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-]+$/'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:20'],
            'nombre_personnes' => ['required', 'integer', 'min:1', 'max:6'], // Limite basique pour éviter les abus de groupe
            'date_heure_debut' => ['required', 'date', 'after:+12 hours'], // LA RÈGLE DES 12 HEURES !
            'cible_type' => ['nullable', 'string'],
            'cible_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * Personnalisation des messages d'erreur (en français).
     */
    public function messages(): array
    {
        return [
            'date_heure_debut.after' => 'Vous devez réserver au moins 12 heures à l\'avance.',
            'nombre_personnes.max' => 'Pour les groupes de plus de 20 personnes, veuillez nous contacter directement.',
            // Tu pourras ajouter d'autres messages personnalisés ici plus tard
        ];
    }
}