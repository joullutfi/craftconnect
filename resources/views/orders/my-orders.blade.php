@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-3xl font-bold">Mijn Bestellingen</h1>

        <a href="{{ route('products.index') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
            Bekijk producten
        </a>
    </div>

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

    @if ($orders->isEmpty())
        <div class="bg-white shadow rounded-lg p-6">
            <p class="text-gray-500 mb-4">Je hebt nog geen bestellingen geplaatst.</p>

            <a href="{{ route('products.index') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                Producten bekijken
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($orders as $order)
                <div class="bg-white border rounded-lg shadow-sm p-5">
                    <h2 class="text-xl font-semibold mb-2">
                        {{ $order->product->name ?? 'Product niet gevonden' }}
                    </h2>

                    <p class="text-sm text-gray-500 mb-2">
                        <span class="font-medium">Maker:</span>
                        {{ $order->maker->name ?? 'Onbekend' }}
                    </p>

                    <p class="text-sm text-gray-500 mb-2">
                        <span class="font-medium">Status:</span>
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </p>

                    <p class="text-sm text-gray-500 mb-2">
                        <span class="font-medium">Besteld op:</span>
                        {{ $order->created_at->format('d-m-Y H:i') }}
                    </p>

                    @if($order->status_message)
                        <div class="mt-3 bg-gray-50 border rounded p-3">
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Statusbericht:</span>
                                {{ $order->status_message }}
                            </p>
                        </div>
                    @endif

                    <p class="text-lg font-bold mt-4 mb-4">
                        €{{ number_format($order->price, 2, ',', '.') }}
                    </p>

                    <div class="flex flex-wrap gap-3">
                        @if($order->status === 'shipped' && !$order->review)
                            <a href="{{ route('reviews.create', $order) }}"
                               class="inline-block bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded">
                                Review plaatsen
                            </a>
                        @endif

                        @if($order->review)
                            <span class="inline-block bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded">
                                Review geplaatst
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection