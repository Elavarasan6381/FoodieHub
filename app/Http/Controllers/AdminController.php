<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function isAdmin(): bool
    {
        return session('admin_logged_in') === true;
    }

    public function showLogin(): View|RedirectResponse
    {
        if ($this->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (
            $credentials['email'] === $adminEmail &&
            $adminPassword &&
            Hash::check($credentials['password'], $adminPassword)
        ) {
            $request->session()->regenerate();

            session(['admin_logged_in' => true]);

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Invalid admin email or password.'
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_logged_in');

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard(Request $request): View|RedirectResponse
    {
        if (!$this->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');

        $ordersQuery = Order::with('items')->latest();

        if ($fromDate) {
            $ordersQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $ordersQuery->whereDate('created_at', '<=', $toDate);
        }

        $orders = $ordersQuery->get();

        $totalOrders = $orders->count();

        $totalRevenue = $orders->where('status', '!=', 'Cancelled')
            ->sum('total');

        $foods = Food::latest()->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'orders',
            'foods',
            'fromDate',
            'toDate'
        ));
    }

    public function updateOrderStatus(
        Request $request,
        $id
    ): RedirectResponse {
        if (!$this->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'status' => [
                'required',
                'in:Pending,Confirmed,Preparing,Delivered,Cancelled'
            ],
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',
            "Order #{$order->id} updated."
        );
    }

    public function storeFood(Request $request): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:foods,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:1'],
            'cuisine' => [
                'required',
                'in:south-indian,non-veg,rice-meals'
            ],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $imagePath = $request->file('image')
            ->store('foods', 'public');

        Food::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'price' => $validated['price'],
            'cuisine' => $validated['cuisine'],
            'image' => $imagePath,
            'available' => true,
        ]);

        return back()->with(
            'success',
            'New dish added successfully.'
        );
    }

    public function updateFood(
        Request $request,
        $id
    ): RedirectResponse {
        if (!$this->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $food = Food::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                'unique:foods,name,' . $food->id
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:1'],
            'cuisine' => [
                'required',
                'in:south-indian,non-veg,rice-meals'
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $imagePath = $food->image;

        if ($request->hasFile('image')) {

            if ($food->image) {
                Storage::disk('public')->delete($food->image);
            }

            $imagePath = $request->file('image')
                ->store('foods', 'public');
        }

        $food->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'price' => $validated['price'],
            'cuisine' => $validated['cuisine'],
            'image' => $imagePath,
        ]);

        return back()->with(
            'success',
            'Food item updated successfully.'
        );
    }

    public function destroyFood($id): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $food = Food::findOrFail($id);

        if ($food->image) {
            Storage::disk('public')->delete($food->image);
        }

        $food->delete();

        return back()->with(
            'success',
            'Food item deleted.'
        );
    }
}
