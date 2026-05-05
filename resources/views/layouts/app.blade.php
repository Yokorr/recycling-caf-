<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycling Café - @yield('titre', 'Réservation')</title>
    
    <!-- C'est ici que Laravel injecte Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-beige-creme text-marron-cafe font-sans antialiased min-h-screen flex flex-col">

    <!-- Barre de navigation -->
    <header class="bg-marron-cafe text-beige-creme shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-5 flex justify-between items-center">
            <a href="{{ route('accueil') }}" class="text-2xl font-bold tracking-wider">
                🌿 Recycling Café
            </a>
            <nav class="space-x-4">
                <a href="{{ route('accueil') }}" class="hover:text-beige-sable transition duration-300">Accueil</a>
                <!-- Tu pourras ajouter "Nos Animations", "Contact" ici plus tard -->
            </nav>
        </div>
    </header>

    <!-- Contenu principal dynamique -->
    <main class="flex-grow max-w-7xl mx-auto px-4 py-10 w-full">
        <!-- Laravel insérera le contenu des autres pages ici -->
        @yield('contenu')
    </main>

    <!-- Pied de page -->
    <footer class="bg-marron-cafe text-beige-creme text-center py-6 mt-auto">
        <p class="text-sm">&copy; {{ date('Y') }} Recycling Café. Tous droits réservés.</p>
    </footer>

</body>
</html>