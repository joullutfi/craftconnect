<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - CraftConnect</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">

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

<main class="max-w-7xl mx-auto px-4 py-10">

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-6">
        <a href="{{ route('products.index') }}"
           class="text-blue-600 hover:underline">
            ← Terug naar producten
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-xl shadow p-6 flex items-center justify-center min-h-[420px]">
            <div class="text-center">
                <div class="w-40 h-40 mx-auto rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-5xl font-bold">
                    {{ strtoupper(substr($product->name, 0, 1)) }}
                </div>

                <p class="text-gray-500 mt-6">
                    Hier kan later een productafbeelding komen.
                </p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-4xl font-bold mb-3">
                {{ $product->name }}
            </h1>

            <div class="space-y-2 mb-6 text-sm text-gray-600">
                <p>
                    <strong>Categorie:</strong>
                    {{ $product->category->name ?? 'Geen categorie' }}
                </p>

                <p>
                    <strong>Maker:</strong>
                    {{ $product->user->name ?? 'Onbekend' }}
                </p>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($product->status) }}
                </p>
            </div>

            <div class="mb-6">
                <span class="text-3xl font-bold text-blue-700">
                    €{{ number_format($product->price, 2, ',', '.') }}
                </span>
            </div>

            <div class="mb-8">
                <h2 class="text-xl font-semibold mb-3">Beschrijving</h2>
                <p class="text-gray-700 leading-7">
                    {{ $product->description }}
                </p>
            </div>

            <div class="flex flex-wrap gap-4">
                @auth
                    @if(auth()->id() === $product->user_id)
                        <a href="{{ route('products.edit', $product) }}"
                           class="bg-yellow-500 text-white px-6 py-3 rounded font-semibold hover:bg-yellow-600">
                            Bewerk jouw product
                        </a>
                    @else
                        <form action="{{ route('orders.store', $product) }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="bg-blue-600 text-white px-6 py-3 rounded font-semibold hover:bg-blue-700">
                                Bestel product
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="bg-blue-600 text-white px-6 py-3 rounded font-semibold hover:bg-blue-700">
                        Log in om te bestellen
                    </a>
                @endauth

                <a href="{{ route('products.index') }}"
                   class="bg-gray-200 text-gray-800 px-6 py-3 rounded font-semibold hover:bg-gray-300">
                    Meer producten
                </a>
            </div>
        </div>
    </div>

    <!-- Reviews -->
    <section class="mt-12">
        <div class="bg-white rounded-xl shadow p-8">
            <h2 class="text-2xl font-bold mb-6">Reviews</h2>

            @if($product->reviews->isEmpty())
                <p class="text-gray-500">Er zijn nog geen reviews voor dit product.</p>
            @else
                <div class="space-y-6">
                    @foreach($product->reviews as $review)
                        <div class="border-b pb-6 last:border-b-0 last:pb-0">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-semibold">
                                    {{ $review->user->name ?? 'Onbekend' }}
                                </h3>

                                <span class="text-sm text-gray-500">
                                    {{ $review->created_at->format('d-m-Y') }}
                                </span>
                            </div>

                            <p class="text-yellow-500 font-semibold mb-2">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </p>

                            <p class="text-gray-700">
                                {{ $review->comment ?: 'Geen toelichting gegeven.' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

</main>

<footer class="bg-white border-t mt-12">
    <div class="max-w-7xl mx-auto px-4 py-6 flex justify-between">
        <p class="text-gray-500 text-sm">
            © {{ date('Y') }} CraftConnect
        </p>
    </div>
</footer>

</body>
</html>