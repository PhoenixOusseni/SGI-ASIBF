<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $table = 'parametres';

    protected $fillable = [
        'raison_sociale',
        'sigle',
        'adresse',
        'bp',
        'ville',
        'pays',
        'telephone',
        'email',
        'site',
        'ifu',
        'rccm',
        'capital',
        'devise',
        'exercice',
        'mention',
    ];

    public static function actuel(): self
    {
        return static::query()->first() ?? static::query()->create([
            'raison_sociale' => 'ASIBF SA',
            'sigle' => 'SGI',
            'devise' => 'F CFA',
            'exercice' => now()->format('Y'),
            'mention' => 'SGI-ASIBF',
        ]);
    }

    public function entete(): string
    {
        $sigle = trim((string) $this->sigle);

        return $sigle !== '' ? $this->raison_sociale.' · '.$sigle : (string) $this->raison_sociale;
    }

    public function annee(): string
    {
        $annee = trim((string) $this->exercice);

        return preg_match('/^\d{4}$/', $annee) === 1 ? $annee : now()->format('Y');
    }

    public function coordonnees(): string
    {
        return collect([
            $this->adresse,
            filled($this->bp) ? 'BP '.$this->bp : null,
            $this->ville,
            $this->pays,
            $this->telephone,
            $this->email,
            $this->site,
        ])->filter(fn ($valeur) => filled($valeur))->implode(' · ');
    }

    public function legales(): string
    {
        return collect([
            filled($this->ifu) ? 'IFU '.$this->ifu : null,
            filled($this->rccm) ? 'RCCM '.$this->rccm : null,
            filled($this->capital) ? 'Capital '.$this->capital : null,
        ])->filter()->implode(' · ');
    }

    public function pied(): string
    {
        $mention = trim((string) $this->mention);

        return $mention !== '' ? $mention : $this->entete();
    }
}
