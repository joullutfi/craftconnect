<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Bewerken</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-6">

    <div class="mb-6 flex gap-3">
        <a href="{{ route('products.my') }}" class="text-blue-600">
            ← Terug naar mijn producten
        </a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Product Bewerken</h1>

    <!-- Validatiefouten -->
    @if ($errors->any())
        <div class="bg-red-200 text-red-900 p-4 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <!-- Naam -->
        <div class="mb-4">
            <label class="block font-bold mb-1">Naam</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
                class="w-full border p-2 rounded"
                required
            >
        </div>

        <!-- Beschrijving -->
        <div class="mb-4">
            <label class="block font-bold mb-1">Beschrijving</label>
            <textarea
                name="description"
                class="w-full border p-2 rounded"
                required
            >{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- Prijs -->
        <div class="mb-4">
            <label class="block font-bold mb-1">Prijs</label>
            <input
                type="number"
                name="price"
                value="{{ old('price', $product->price) }}"
                class="w-full border p-2 rounded"
                required
            >
        </div>

        <!-- Categorie -->
        <div class="mb-6">
            <label class="block font-bold mb-1">Categorie</label>
            <select name="category_id" class="w-full border p-2 rounded">
                <option value="">-- Kies categorie --</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Knoppen -->
        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Opslaan
            </button>

            <a href="{{ route('products.my') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                Annuleren
            </a>
        </div>
    </form>

</div>

</body>
</html>