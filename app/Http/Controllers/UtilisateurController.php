<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UtilisateurController extends Controller
{
    public function index(Request $request): View
    {
        $comptes = User::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $terme = '%'.$request->string('q').'%';
                $query->where(function ($filtre) use ($terme) {
                    $filtre->where('name', 'like', $terme)->orWhere('email', 'like', $terme);
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('parametrage.utilisateurs.index', [
            'comptes' => $comptes,
        ]);
    }

    public function create(): View
    {
        return view('parametrage.utilisateurs.form', [
            'compte' => new User(['actif' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valider($request);
        $data['password'] = $request->string('password')->toString();

        User::query()->create($data);

        return redirect()->route('utilisateurs.index')->with('status', 'Le compte a été créé.');
    }

    public function edit(User $utilisateur): View
    {
        return view('parametrage.utilisateurs.form', [
            'compte' => $utilisateur,
        ]);
    }

    public function update(Request $request, User $utilisateur): RedirectResponse
    {
        $this->protegerCompte($request, $utilisateur);
        $data = $this->valider($request, $utilisateur);

        if ($request->filled('password')) {
            $data['password'] = $request->string('password')->toString();
        }

        $utilisateur->update($data);

        return redirect()->route('utilisateurs.index')->with('status', 'Le compte a été mis à jour.');
    }

    public function destroy(User $utilisateur): RedirectResponse
    {
        if ($utilisateur->is(auth()->user())) {
            return back()->with('erreur', 'Vous ne pouvez pas supprimer votre propre compte');
        }

        if ($utilisateur->is_admin && User::query()->where('is_admin', true)->count() === 1) {
            return back()->with('erreur', 'Le projet doit conserver au moins un administrateur');
        }

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')->with('status', 'Le compte a été supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function valider(Request $request, ?User $compte = null): array
    {
        $motDePasse = $compte ? ['nullable', 'string', 'min:8', 'confirmed'] : ['required', 'string', 'min:8', 'confirmed'];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($compte?->id)],
            'password' => $motDePasse,
            'is_admin' => ['nullable', 'boolean'],
            'actif' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Indiquez le nom du compte.',
            'email.required' => 'Indiquez une adresse e-mail.',
            'email.email' => 'Cette adresse e-mail n’est pas valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Indiquez un mot de passe.',
            'password.min' => 'Le mot de passe contient au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        return [
            'name' => $data['name'],
            'email' => $data['email'],
            'is_admin' => $request->boolean('is_admin'),
            'actif' => $request->boolean('actif'),
        ];
    }

    private function protegerCompte(Request $request, User $compte): void
    {
        if ($compte->is(auth()->user()) && ! $request->boolean('actif')) {
            throw ValidationException::withMessages([
                'actif' => 'Vous ne pouvez pas désactiver votre propre compte.',
            ]);
        }

        if ($compte->is_admin && ! $request->boolean('is_admin') && User::query()->where('is_admin', true)->count() === 1) {
            throw ValidationException::withMessages([
                'is_admin' => 'Le projet doit conserver au moins un administrateur.',
            ]);
        }
    }
}
