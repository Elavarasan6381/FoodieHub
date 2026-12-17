<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showAuth(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->intended(route('cart'));
        }

        $mode = $request->query('mode', 'check');
        return view('login', compact('mode'));
    }

    public function checkUser(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            return response()->json([
                'exists' => true,
                'name' => $user->name,
            ]);
        }

        return response()->json([
            'exists' => false,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('cart'))->with('success', 'Welcome back to FoodieHub!');
        }

        return back()
            ->withErrors(['login_error' => 'Incorrect password. Please try again.'])
            ->withInput($request->only('email'))
            ->with('auth_mode', 'login');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'mobile' => ['required', 'digits:10'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ];

        if (Schema::hasColumn('users', 'mobile')) {
            $userData['mobile'] = $validated['mobile'];
        }

        $user = User::create($userData);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('cart'))->with('success', 'Account created! Complete your order.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
