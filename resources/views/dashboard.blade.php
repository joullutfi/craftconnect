<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Welkom op je dashboard</h1>

                <p class="mb-6 text-gray-700">
                    Je bent succesvol ingelogd.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.my') }}"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded">
                        Mijn Producten
                    </a>

                    <a href="{{ route('products.create') }}"
                       class="inline-block bg-green-600 text-white px-4 py-2 rounded">
                        Nieuw Product
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="inline-block bg-gray-600 text-white px-4 py-2 rounded">
                        Alle Producten
                    </a>

                    <a href="{{ route('orders.my') }}"
                       class="inline-block bg-purple-600 text-white px-4 py-2 rounded">
                        Mijn Bestellingen
                    </a>

                    <a href="{{ route('orders.maker') }}"
                       class="inline-block bg-orange-600 text-white px-4 py-2 rounded">
                        Binnengekomen Orders
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>