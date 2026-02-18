<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string|max:255',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        // Create user
        $user = User::create([
            'fname'    => $validated['first_name'],
            'lname'    => $validated['last_name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'address'  => $validated['address'],
            'password' => Hash::make($validated['password']),
            'image'    => 'https://i.pinimg.com/736x/3c/ae/07/3cae079ca0b9e55ec6bfc1b358c9b1e2.jpg',
            'role'     => 'user',
        ]);

        // Auto login
        Auth::login($user);

        // Redirect with success message
        return redirect()
            ->route('products.display')
            ->with('success', 'Inscription réussie ! Bienvenue, ' . $user->fname . ' !');
    }

}
