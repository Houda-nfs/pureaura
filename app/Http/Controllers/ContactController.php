<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact'); // ta page contact.blade.php
    }

    public function store(Request $request)
    {
        // Vérifier si l'utilisateur est connecté
        if(!Auth::check()){
            return redirect()->route('login'); // Redirection vers login
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Enregistrer le message avec l'ID de l'utilisateur
        $contact = new Contact();
        $contact->user_id = Auth::id(); // Id de l'utilisateur connecté
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->status = 'new';
        $contact->save();

        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès !');
    }
}
