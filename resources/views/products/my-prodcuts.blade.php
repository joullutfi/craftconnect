@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- 
        Pagina header
        Hier tonen we de titel en een knop om een nieuw product toe te voegen
    --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-3xl font-bold">Mijn Producten</h1>

        <a href="{{ route('products.create') }}"
   class="inline-block bg-green-600 text-white px-4 py-2 rounded">
    Nieuw Product
</a>
    </div>

    {{--
        Succesmelding
        Deze melding verschijnt bijvoorbeeld na create, update of delete
    --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{--
        Controle: heeft gebruiker producten?
        Zo niet, dan tonen we een nette melding
    --}}
    @if ($products->isEmpty())
        <div class="bg-white shadow rounded-lg p-6">
            <p class="text-gray-500 mb-4">Je hebt nog geen producten geplaatst.</p>

            <a href="{{ route('products.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                Maak je eerste product
            </a>
        </div>
    @else

        {{--
            Producten grid
            Toont alle producten van de ingelogde gebruiker
        --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach ($products as $product)
                <div class="bg-white border rounded-lg shadow-sm overflow-hidden">

                    {{-- 
                        Product inhoud
                    --}}
                    <div class="p-5">

                        {{-- Product naam --}}
                        <h2 class="text-xl font-semibold mb-2">
                            {{ $product->name }}
                        </h2>

                        {{-- Categorie --}}
                        <p class="text-sm text-gray-500 mb-2">
                            <span class="font-medium">Categorie:</span>
                            {{ $product->category->name ?? 'Geen categorie' }}
                        </p>

                        {{-- Status --}}
                        <p class="text-sm text-gray-500 mb-2">
                            <span class="font-medium">Status:</span>
                            {{ ucfirst($product->status) }}
                        </p>

                        {{-- Beschrijving --}}
                        <p class="text-gray-700 mb-4">
                            {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                        </p>

                        {{-- Prijs --}}
                        <p class="text-lg font-bold mb-4">
                            €{{ number_format($product->price, 2, ',', '.') }}
                        </p>

                        {{--
                            Actieknoppen
                            Bekijk = detailpagina
                            Bewerken = editpagina
                            Verwijderen = delete request
                        --}}
                        <div class="flex flex-wrap gap-3">

                            {{-- Bekijk knop --}}
                            <a href="{{ route('products.show', $product) }}"
                               class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 py-2 rounded">
                                Bekijk
                            </a>

                            {{-- Bewerken knop --}}
                            @can('update', $product)
                                <a href="{{ route('products.edit', $product) }}"
                                   class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium px-3 py-2 rounded">
                                    Bewerken
                                </a>
                            @endcan

                            {{-- Verwijderen knop --}}
                            @can('delete', $product)
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Weet je zeker dat je dit product wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-3 py-2 rounded">
                                        Verwijderen
                                    </button>
                                </form>
                            @endcan

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection