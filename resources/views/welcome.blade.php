@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
    
    <!-- Zone des messages de succès ou d'erreur (venant de notre Contrôleur) -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 text-center" role="alert">
            <span class="block sm:inline font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 text-center" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Message de présentation -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Réservez votre moment.</h1>
        <p class="text-lg text-marron-clair max-w-2xl mx-auto">
            Bienvenue dans notre espace de vie. Choisissez votre créneau pour venir profiter de nos tables ou participer à l'une de nos prochaines animations.
        </p>
    </div>

    <!-- Le Calendrier -->
    <div class="bg-white p-6 md:p-8 rounded-xl shadow-md border border-beige-sable max-w-5xl mx-auto relative z-0">
        <div id="calendar" class="min-h-[600px]"></div>
    </div>

    <!-- LA FENÊTRE MODALE DU FORMULAIRE (Cachée par défaut avec 'hidden') -->
    <div id="reservationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-beige-creme rounded-xl shadow-2xl max-w-md w-full p-6 relative">
            
            <!-- Bouton fermer (Croix) -->
            <button id="closeModal" class="absolute top-4 right-4 text-marron-cafe hover:text-red-600 font-bold text-xl">
                &times;
            </button>

            <h2 class="text-2xl font-bold mb-6 text-marron-cafe border-b border-marron-clair pb-2">Nouvelle Réservation</h2>

            <!-- Le Formulaire qui pointe vers notre route sécurisée -->
            <form action="{{ route('reservation.store') }}" method="POST" class="space-y-4">
                @csrf <!-- Protection obligatoire Laravel -->

                <!-- Champ caché rempli automatiquement par le calendrier -->
                <input type="hidden" name="date_heure_debut" id="date_heure_debut">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Prénom</label>
                        <input type="text" name="prenom" required class="w-full border border-marron-clair rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-marron-cafe bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nom</label>
                        <input type="text" name="nom" required class="w-full border border-marron-clair rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-marron-cafe bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" name="email" required class="w-full border border-marron-clair rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-marron-cafe bg-white">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Téléphone</label>
                    <input type="tel" name="telephone" required class="w-full border border-marron-clair rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-marron-cafe bg-white">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Nombre de personnes (Max 6)</label>
                    <input type="number" name="nombre_personnes" min="1" max="6" value="1" required class="w-full border border-marron-clair rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-marron-cafe bg-white">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-marron-cafe hover:bg-marron-clair text-beige-creme font-bold py-3 rounded transition duration-300 shadow-md">
                        Confirmer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection