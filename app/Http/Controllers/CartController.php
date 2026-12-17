<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('cart', ['cart' => $this->cart()]);
    }

    public function add(Request $request, Food $food): RedirectResponse
    {
        abort_unless($food->available, 404);

        $cart = $request->session()->get('cart', []);
        $cart[$food->id] = ($cart[$food->id] ?? 0) + 1;
        $request->session()->put('cart', $cart);

        return back()->with('success', $food->name.' added to cart.');
    }

    public function update(Request $request, Food $food): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = $request->session()->get('cart', []);
        $cart[$food->id] = $validated['quantity'];
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, Food $food): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$food->id]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Item removed.');
    }

    private function cart(): array
    {
        $cart = request()->session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach (Food::whereIn('id', array_keys($cart))->get() as $food) {
            $quantity = (int) $cart[$food->id];
            $subtotal = $food->price * $quantity;
            $items[] = compact('food', 'quantity', 'subtotal');
            $total += $subtotal;
        }

        return compact('items', 'total');
    }
}
