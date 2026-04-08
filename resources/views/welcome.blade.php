<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CraftConnect</title>

    {{-- Gebruik de Tailwind/CSS en JS van Laravel/Breeze --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- =========================
         HEADER / NAVBAR
    ========================== -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                CraftConnect
            </a>

            <nav class="flex items-center gap-3">
                <a href="{{ route('products.index') }}"
                   class="text-gray-700 hover:text-blue-600 font-medium">
                    Producten
                </a>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">
                        Dashboard
                    </a>

                    <a href="{{ route('products.my') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Mijn Producten
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-700 hover:text-blue-600 font-medium">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Registreren
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- =========================
         HERO SECTION
    ========================== -->
    <section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 py-20">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    Ontdek handgemaakte producten van creatieve makers
                </h1>

                <p class="text-lg md:text-xl text-blue-100 mb-8">
                    CraftConnect brengt makers en kopers samen op één platform.
                    Bekijk unieke producten, beheer je eigen aanbod en ontdek nieuw creatief werk.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}"
                       class="bg-white text-blue-700 px-6 py-3 rounded font-semibold hover:bg-gray-100">
                        Bekijk producten
                    </a>

                    @auth
                        <a href="{{ route('products.create') }}"
                           class="bg-blue-900 text-white px-6 py-3 rounded font-semibold hover:bg-blue-950">
                            Nieuw product toevoegen
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="bg-blue-900 text-white px-6 py-3 rounded font-semibold hover:bg-blue-950">
                            Start als maker
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- =========================
         OVER HET PLATFORM
    ========================== -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Waarom CraftConnect?</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Een platform waar makers hun werk professioneel kunnen presenteren
                    en kopers eenvoudig unieke handgemaakte producten kunnen ontdekken.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold mb-3">Unieke producten</h3>
                    <p class="text-gray-600">
                        Ontdek handgemaakte items zoals sieraden, keramiek, textiel en kunstwerken.
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold mb-3">Voor makers</h3>
                    <p class="text-gray-600">
                        Beheer je eigen producten, toon je portfolio en bereik nieuwe kopers.
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold mb-3">Gebruiksvriendelijk</h3>
                    <p class="text-gray-600">
                        Een duidelijke website met dashboard, productbeheer en een professioneel overzicht.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================
         CATEGORIEËN
    ========================== -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold">Categorieën</h2>
                    <p class="text-gray-600 mt-2">Verken producten per categorie.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($categories as $category)
                    <div class="bg-gray-100 rounded-lg p-5 text-center shadow-sm hover:shadow transition">
                        <h3 class="font-semibold text-lg">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-500 mt-2">
                            {{ $category->description ?? 'Creatieve categorie' }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">Er zijn nog geen categorieën toegevoegd.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================
         UITGELICHTE PRODUCTEN
    ========================== -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold">Uitgelichte producten</h2>
                    <p class="text-gray-600 mt-2">Bekijk de nieuwste producten op het platform.</p>
                </div>

                <a href="{{ route('products.index') }}"
                   class="text-blue-600 font-semibold hover:underline">
                    Bekijk alle producten →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($featuredProducts as $product)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2">
                                {{ $product->name }}
                            </h3>

                            <p class="text-sm text-gray-500 mb-2">
                                Categorie: {{ $product->category->name ?? 'Geen categorie' }}
                            </p>

                            <p class="text-sm text-gray-500 mb-3">
                                Maker: {{ $product->user->name ?? 'Onbekend' }}
                            </p>

                            <p class="text-gray-700 mb-4">
                                {{ \Illuminate\Support\Str::limit($product->description, 120) }}
                            </p>

                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-blue-700">
                                    €{{ number_format($product->price, 2, ',', '.') }}
                                </span>

                                <a href="{{ route('products.show', $product) }}"
                                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Bekijk product
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow p-6">
                        <p class="text-gray-500">Er zijn nog geen producten beschikbaar.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================
         CALL TO ACTION
    ========================== -->
    <section class="py-16 bg-gray-900 text-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">
                Klaar om jouw producten te delen?
            </h2>

            <p class="text-gray-300 mb-8">
                Maak een account aan en begin direct met het aanbieden van jouw creatieve werk.
            </p>

            @auth
                <a href="{{ route('products.create') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded font-semibold hover:bg-blue-700">
                    Voeg een product toe
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded font-semibold hover:bg-blue-700">
                    Registreren
                </a>
            @endauth
        </div>
    </section>

    <!-- =========================
         FOOTER
    ========================== -->
    <footer class="bg-white border-t">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} CraftConnect. Alle rechten voorbehouden.
            </p>

            <div class="flex gap-4 text-sm">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600">Home</a>
                <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-blue-600">Producten</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-blue-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Login</a>
                @endauth
            </div>
        </div>
    </footer>

</body>
</html>