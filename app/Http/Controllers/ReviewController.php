<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Toon het reviewformulier voor een bestelling.
     */
    public function create(Order $order)
    {
        // Alleen de koper van deze bestelling mag reviewen
        if ($order->buyer_id !== auth()->id()) {
            abort(403, 'Je mag voor deze bestelling geen review plaatsen.');
        }

        // Alleen review toestaan als product verzonden is
        if ($order->status !== 'shipped') {
            return redirect()
                ->route('orders.my')
                ->with('error', 'Je kunt pas een review plaatsen als het product is verzonden.');
        }

        // Als er al een review bestaat, niet nog een keer toestaan
        if ($order->review) {
            return redirect()
                ->route('orders.my')
                ->with('error', 'Voor deze bestelling is al een review geplaatst.');
        }

        return view('reviews.create', compact('order'));
    }

    /**
     * Sla een review op.
     */
    public function store(Request $request, Order $order)
    {
        // Alleen de koper van deze bestelling mag reviewen
        if ($order->buyer_id !== auth()->id()) {
            abort(403, 'Je mag voor deze bestelling geen review plaatsen.');
        }

        // Alleen review toestaan als product verzonden is
        if ($order->status !== 'shipped') {
            return redirect()
                ->route('orders.my')
                ->with('error', 'Je kunt pas een review plaatsen als het product is verzonden.');
        }

        // Geen dubbele review per order
        if ($order->review) {
            return redirect()
                ->route('orders.my')
                ->with('error', 'Voor deze bestelling is al een review geplaatst.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'order_id' => $order->id,
            'product_id' => $order->product_id,
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('orders.my')
            ->with('success', 'Review succesvol geplaatst.');
    }
}