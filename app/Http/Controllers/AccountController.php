<?php

namespace App\Http\Controllers;

use App\Models\CustomFormulation;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = collect();
        $formulations = collect();

        if ($user) {
            $orders = Order::where('user_id', $user->id)
                ->orWhere('email', $user->email)
                ->with('items')
                ->latest()
                ->get();

            $formulations = CustomFormulation::where('email', $user->email)
                ->orWhere('phone', $user->phone)
                ->latest()
                ->get();
        }

        return view('pages.account', compact('user', 'orders', 'formulations'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('account.index')->with('success', 'Bienvenue dans votre espace Natur’Derm !');
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects. Vous pouvez utiliser le compte démo cliente@naturdermcosmetics.com / password.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'required|string|max:40',
            'city' => 'nullable|string|max:80',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? 'Dakar',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect()->route('account.index')->with('success', 'Votre compte Natur’Derm a été créé avec succès !');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Vous avez été déconnecté(e).');
    }
}

