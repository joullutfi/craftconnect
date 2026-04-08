@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="mb-6">
        <a href="{{ route('orders.maker') }}" class="text-blue-600 hover:underline">
            ← Terug naar binnengekomen orders
        </a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Bestellingsstatus aanpassen</h1>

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
        <h2 class="text-xl font-semibold mb-3">{{ $order->product->name ?? 'Product niet gevonden' }}</h2>

        <p class="text-sm text-gray-600 mb-2">
            <span class="font-medium">Koper:</span>
            {{ $order->buyer->name ?? 'Onbekend' }}
        </p>

        <p class="text-sm text-gray-600">
            <span class="font-medium">Huidige status:</span>
            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
        </p>
    </div>

    <form action="{{ route('orders.update', $order) }}" method="POST" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="status" class="block font-semibold mb-2">Nieuwe status</label>
            <select name="status" id="status" class="w-full border rounded px-3 py-2">
                <option value="pending" {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="in_production" {{ old('status', $order->status) === 'in_production' ? 'selected' : '' }}>
                    In productie
                </option>
                <option value="shipped" {{ old('status', $order->status) === 'shipped' ? 'selected' : '' }}>
                    Verzonden
                </option>
                <option value="rejected" {{ old('status', $order->status) === 'rejected' ? 'selected' : '' }}>
                    Geweigerd
                </option>
                <option value="refunded" {{ old('status', $order->status) === 'refunded' ? 'selected' : '' }}>
                    Terugbetaald
                </option>
            </select>
        </div>

        <div class="mb-6">
            <label for="status_message" class="block font-semibold mb-2">Statusbeschrijving</label>
            <textarea
                name="status_message"
                id="status_message"
                rows="5"
                class="w-full border rounded px-3 py-2"
                placeholder="Voeg hier een korte toelichting toe..."
            >{{ old('status_message', $order->status_message) }}</textarea>
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded">
            Status opslaan
        </button>
    </form>
</div>
@endsection