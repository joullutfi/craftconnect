<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Producten</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Alle Producten</h1>

        <div class="flex gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-gray-700 text-white px-4 py-2 rounded">
                    Dashboard
                </a>

                <a href="{{ route('products.my') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Mijn Producten
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Login
                </a>
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-200 text-green-900 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($products as $product)
            <div class="bg-white p-4 rounded shadow">

                <h2 class="text-xl font-bold">
                    {{ $product->name }}
                </h2>

                <p class="text-gray-600 mt-2">
                    {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                </p>

                <p class="text-sm mt-2">
                    <strong>Categorie:</strong>
                    {{ $product->category->name ?? 'Geen categorie' }}
                </p>

                <p class="text-sm">
                    <strong>Maker:</strong>
                    {{ $product->user->name ?? 'Onbekend' }}
                </p>

                <p class="mt-2 font-bold">
                    {{ $product->price }} credits
                </p>

                <div class="mt-4 flex gap-3 items-center">
                    <a href="{{ route('products.show', $product) }}"
                       class="text-blue-600">
                        Bekijk
                    </a>

                    @can('update', $product)
                        <a href="{{ route('products.edit', $product) }}"
                            class="text-yellow-600">
                             Bewerken
                        </a>
                            @endcan

                            @can('delete', $product)
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Weet je zeker dat je dit product wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600">
                                        Verwijderen
                                    </button>
                                </form>
                            @endcan
                </div>
                

            </div>
        @empty
            <div class="bg-white p-6 rounded shadow col-span-full">
                Geen producten gevonden.
            </div>
        @endforelse
    </div>

</div>

</body>
</html>