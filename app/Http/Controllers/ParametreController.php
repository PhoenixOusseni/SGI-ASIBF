<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use App\Support\JournalUsage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParametreController extends Controller
{
    public function edit(): View
    {
        return view('parametrage.societe', [
            'parametre' => Parametre::actuel(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'raison_sociale' => ['required', 'string', 'max:120'],
            'sigle' => ['nullable', 'string', 'max:30'],
            'adresse' => ['nullable', 'string', 'max:180'],
            'bp' => ['nullable', 'string', 'max:40'],
            'ville' => ['nullable', 'string', 'max:80'],
            'pays' => ['nullable', 'string', 'max:80'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'site' => ['nullable', 'string', 'max:120'],
            'ifu' => ['nullable', 'string', 'max:30'],
            'rccm' => ['nullable', 'string', 'max:40'],
            'capital' => ['nullable', 'string', 'max:80'],
            'devise' => ['required', 'string', 'max:20'],
            'exercice' => ['required', 'digits:4'],
            'mention' => ['nullable', 'string', 'max:180'],
        ], [
            'raison_sociale.required' => 'Indiquez la raison sociale.',
            'email.email' => 'Cette adresse e-mail n’est pas valide.',
            'devise.required' => 'Indiquez la devise affichée sur les montants.',
            'exercice.required' => 'Indiquez l’exercice.',
            'exercice.digits' => 'L’exercice est une année sur quatre chiffres.',
        ]);

        Parametre::actuel()->update($data);

        JournalUsage::noter($request->user(), 'Modification', 'Paramétrage', 'Informations de la société', route('parametres.edit'));

        return redirect()->route('parametres.edit')->with('status', 'Les informations de la société ont été enregistrées.');
    }
}
