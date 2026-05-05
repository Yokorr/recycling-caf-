<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\Parametre; 

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class ReservationController extends Controller
{
    /**
     * Enregistre une nouvelle demande de réservation.
     */
    public function store(StoreReservationRequest $request)
    {
        // SÉCURITÉ 1 : Rate Limiting (Anti-Spam)
        $cleRateLimit = 'reservation-ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($cleRateLimit, 3)) {
            return back()
                ->withErrors(['erreur' => 'Trop de tentatives. Veuillez patienter une minute.'])
                ->withInput();
        }
        RateLimiter::hit($cleRateLimit, 60);

        // --- NOUVEAU : LE CALCUL DE LA JAUGE ---
        // 1. On récupère la capacité globale (20 par défaut si non trouvée)
        $capaciteMax = Parametre::where('cle', 'capacite_maximale_jour')->value('valeur') ?? 20;

        // 2. On additionne les personnes ayant déjà réservé sur ce même créneau
        // On compte les 'confirmee' mais aussi les 'en_attente' pour éviter le surbooking pendant que l'admin valide.
        $placesOccupees = Reservation::where('date_heure_debut', $request->date_heure_debut)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->sum('nombre_personnes');

        // 3. On vérifie si la demande dépasse la capacité restante
        if (($placesOccupees + $request->nombre_personnes) > $capaciteMax) {
            $placesRestantes = max(0, $capaciteMax - $placesOccupees); // max(0, ...) évite d'afficher un nombre négatif
            
            return back()
                ->withErrors(['erreur_jauge' => "Désolé, il ne reste que {$placesRestantes} place(s) disponible(s) pour ce créneau."])
                ->withInput();
        }
        // ---------------------------------------

        // SÉCURITÉ 2 : Transaction
        try {
            DB::beginTransaction();

            $client = Client::firstOrCreate(
                ['email' => $request->email],
                [
                    'prenom' => $request->prenom,
                    'nom' => $request->nom,
                    'telephone' => $request->telephone,
                ]
            );

            $reservation = new Reservation([
                'statut' => 'en_attente',
                'nombre_personnes' => $request->nombre_personnes,
                'date_heure_debut' => $request->date_heure_debut,
                'cible_type' => $request->cible_type,
                'cible_id' => $request->cible_id,
            ]);

            $client->reservations()->save($reservation);

            DB::commit();

            return back()->with('success', 'Votre demande a bien été envoyée au Recycling Café. Nous la validerons très vite !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['erreur' => 'Une erreur technique est survenue. Veuillez réessayer plus tard.'])
                ->withInput();
        }
    }
}