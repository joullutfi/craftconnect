<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Maak een nieuwe bestelling aan voor een product.
     */
    public function store(Product $product)
    {
        /*
        |--------------------------------------------------------------------------
        | Basis checks
        |--------------------------------------------------------------------------
        */

        // Gebruiker mag zijn eigen product niet bestellen
        if (auth()->id() === $product->user_id) {
            return redirect()
                ->back()
                ->with('error', 'Je kunt je eigen product niet bestellen.');
        }

        // Alleen actieve producten mogen besteld worden
        if ($product->status !== 'active') {
            return redirect()
                ->back()
                ->with('error', 'Dit product is momenteel niet beschikbaar.');
        }

        /*
        |--------------------------------------------------------------------------
        | Order aanmaken
        |--------------------------------------------------------------------------
        */
        Order::create([
            'buyer_id' => auth()->id(),
            'maker_id' => $product->user_id,
            'product_id' => $product->id,
            'price' => $product->price,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('orders.my')
            ->with('success', 'Bestelling succesvol geplaatst.');
    }

    /**
     * Toon bestellingen van de ingelogde koper.
     */
    public function myOrders()
    {
        $orders = Order::with(['product', 'maker', 'buyer'])
            ->where('buyer_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.my-orders', compact('orders'));
    }

    /**
     * Toon bestellingen die binnenkomen voor de maker.
     */
    public function makerOrders()
    {
        $orders = Order::with(['product', 'maker', 'buyer'])
            ->where('maker_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.maker-orders', compact('orders'));
    }

    /**
     * Toon formulier om de status van een order te wijzigen.
     */
    public function editMakerOrder(Order $order)
    {
        // Alleen de maker van deze order mag dit aanpassen
        if ($order->maker_id !== auth()->id()) {
            abort(403, 'Je mag deze bestelling niet aanpassen.');
        }

        return view('orders.edit-status', compact('order'));
    }

    /**
     * Werk de orderstatus bij.
     */
    public function updateMakerOrder(Request $request, Order $order)
    {
        // Alleen de maker van deze order mag dit aanpassen
        if ($order->maker_id !== auth()->id()) {
            abort(403, 'Je mag deze bestelling niet aanpassen.');
        }

        /*
        |--------------------------------------------------------------------------
        | Validatie
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate([
            'status' => 'required|in:pending,in_production,shipped,rejected,refunded',
            'status_message' => 'nullable|string|max:1000',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Order updaten
        |--------------------------------------------------------------------------
        */
        $order->update([
            'status' => $validated['status'],
            'status_message' => $validated['status_message'] ?? null,
        ]);

        return redirect()
            ->route('orders.maker')
            ->with('success', 'Bestellingsstatus succesvol bijgewerkt.');
    }
}