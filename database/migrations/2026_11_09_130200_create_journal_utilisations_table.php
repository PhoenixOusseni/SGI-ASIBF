<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_utilisations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('action', 30);
            $table->string('module', 40);
            $table->string('libelle', 180);
            $table->string('lien', 255)->nullable();
            $table->timestamp('created_at');
            $table->index(['user_id', 'created_at']);
        });

        $this->reprendre();
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_utilisations');
    }

    private function reprendre(): void
    {
        $utilisateurs = DB::table('users')->get(['id', 'name', 'created_at']);
        $signatures = [];

        foreach ($utilisateurs as $utilisateur) {
            foreach (array_unique(array_filter([(string) $utilisateur->name, mb_substr((string) $utilisateur->name, 0, 25)])) as $nom) {
                $signatures[$nom][] = $utilisateur->id;
            }
        }

        $signatures = array_map(
            fn (array $ids) => count(array_unique($ids)) === 1 ? $ids[0] : null,
            $signatures,
        );

        $lignes = [];

        foreach ($utilisateurs as $utilisateur) {
            $lignes[] = [
                'user_id' => $utilisateur->id,
                'action' => 'Ouverture',
                'module' => 'Compte',
                'libelle' => 'Création du compte',
                'lien' => null,
                'created_at' => $utilisateur->created_at ?? now(),
            ];
        }

        $sources = [
            ['fiche_engagements', 'userinsert_fich', 'dateinsert_fich', 'num_fich', 'GIFE', 'Engagement', 'gife.show', null],
            ['produits', 'user_prod_insert', 'date_prod_insert', 'code_xts', 'GIS', 'Produit', 'gis.show', 'produits'],
            ['entrees', 'user_ent_insert', 'date_ent_insert', 'num_ent', 'GIS', 'Entrée de stock', 'gis.show', 'entrees'],
            ['sorties', 'user_sort_insert', 'date_sort_insert', 'num_sort', 'GIS', 'Sortie de stock', 'gis.show', 'sorties'],
        ];

        foreach ($sources as [$table, $auteur, $date, $texte, $module, $prefixe, $route, $ecran]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $auteur)) {
                continue;
            }

            foreach (DB::table($table)->get(['id', $auteur, $date, $texte]) as $ligne) {
                $nom = trim((string) $ligne->{$auteur});
                if ($nom === '' || ! array_key_exists($nom, $signatures) || $signatures[$nom] === null) {
                    continue;
                }

                $quand = $ligne->{$date} ?: ($utilisateurs->firstWhere('id', $signatures[$nom])->created_at ?? now());
                $detail = trim((string) $ligne->{$texte});
                $parametres = $ecran === null ? $ligne->id : [$ecran, $ligne->id];

                $lignes[] = [
                    'user_id' => $signatures[$nom],
                    'action' => 'Création',
                    'module' => $module,
                    'libelle' => mb_substr($prefixe.($detail !== '' ? ' '.$detail : ''), 0, 180),
                    'lien' => route($route, $parametres),
                    'created_at' => $quand,
                ];
            }
        }

        foreach (array_chunk($lignes, 100) as $lot) {
            DB::table('journal_utilisations')->insert($lot);
        }
    }
};
