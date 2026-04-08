@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="mb-6">
        <a href="{{ route('orders.my') }}" class="text-blue-600 hover:underline">
            ← Terug naar mijn bestellingen
        </a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Review plaatsen</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded mb-6">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-2">
            {{ $order->product->name ?? 'Product niet gevonden' }}
        </h2>

        <p class="text-sm text-gray-500">
            Maker: {{ $order->maker->name ?? 'Onbekend' }}
        </p>

        <p class="text-sm text-gray-500 mt-1">
            Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}
        </p>
    </div>

    <form action="{{ route('reviews.store', $order) }}" method="POST" class="bg-white rounded-lg shadow p-6">
        @csrf

        <div class="mb-4">
            <label for="rating" class="block font-semibold mb-2">Beoordeling</label>
            <select name="rating" id="rating" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Kies een score --</option>
                <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 ster</option>
                <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 sterren</option>
                <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 sterren</option>
                <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 sterren</option>
                <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5 sterren</option>
            </select>
        </div>

        <div class="mb-6">
            <label for="comment" class="block font-semibold mb-2">Reviewtekst</label>
            <textarea
                name="comment"
                id="comment"
                rows="5"
                class="w-full border rounded px-3 py-2"
                placeholder="Schrijf hier jouw ervaring..."
            >{{ old('comment') }}</textarea>
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded">
            Review opslaan
        </button>
    </form>
</div>
@endsection