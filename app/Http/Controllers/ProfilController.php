<?php

namespace App\Http\Controllers;

use App\Support\JournalUsage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil', [
            'compte' => $request->user(),
            'activite' => JournalUsage::statistiques($request->user()),
            'historique' => JournalUsage::historique($request->user()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $compte = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($compte->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Indiquez votre nom.',
            'email.required' => 'Indiquez une adresse e-mail.',
            'email.email' => 'Cette adresse e-mail n’est pas valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.min' => 'Le mot de passe contient au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $compte->name = $data['name'];
        $compte->email = $data['email'];

        if ($request->filled('password')) {
            $compte->password = $data['password'];
        }

        $compte->save();

        JournalUsage::noter($compte, 'Modification', 'Compte', 'Mise à jour du profil', route('profil.edit'));

        return redirect()->route('profil.edit')->with('status', 'Votre profil a été mis à jour.');
    }
}
