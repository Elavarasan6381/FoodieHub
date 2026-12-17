<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()->route('cart');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'digits:10'],
            'address' => ['required', 'string', 'max:500'],
            'cart_items' => ['required', 'string'],
        ]);

        $items = json_decode($validated['cart_items'], true);

        if (!is_array($items) || count($items) === 0) {
            return redirect()->route('menu')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($validated, $items) {
            $total = collect($items)->sum(fn ($item) => (float) $item['price'] * (int) $item['quantity']);

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'total' => $total,
                'status' => 'Pending',
            ]);

            foreach ($items as $item) {
                $foodId = is_numeric($item['id'] ?? null) && Food::where('id', (int) $item['id'])->exists()
                    ? (int) $item['id']
                    : null;

                $order->items()->create([
                    'food_id' => $foodId,
                    'name' => $item['name'],
                    'price' => (float) $item['price'],
                    'quantity' => (int) $item['quantity'],
                ]);
            }

            if (auth()->check() && Schema::hasColumn('users', 'mobile') && empty(auth()->user()->mobile)) {
                auth()->user()->update(['mobile' => $validated['phone']]);
            }

            return $order;
        });

        return redirect()->route('success', $order->id);
    }

    public function success($id = null): View
    {
        $order = $id
            ? Order::with('items')->findOrFail($id)
            : Order::with('items')->where('user_id', auth()->id())->latest()->first();

        return view('success', compact('order'));
    }
}
