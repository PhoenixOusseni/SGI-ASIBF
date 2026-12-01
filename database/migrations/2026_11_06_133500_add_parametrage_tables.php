<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
            $table->boolean('actif')->default(true)->after('is_admin');
        });

        DB::table('users')->where('email', 'asibf@sgi.local')->update([
            'is_admin' => true,
            'actif' => true,
        ]);

        if (! DB::table('users')->where('is_admin', true)->exists()) {
            $premier = DB::table('users')->orderBy('id')->value('id');
            if ($premier) {
                DB::table('users')->where('id', $premier)->update(['is_admin' => true]);
            }
        }

        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('raison_sociale', 120);
            $table->string('sigle', 30)->nullable();
            $table->string('adresse', 180)->nullable();
            $table->string('bp', 40)->nullable();
            $table->string('ville', 80)->nullable();
            $table->string('pays', 80)->nullable();
            $table->string('telephone', 40)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('site', 120)->nullable();
            $table->string('ifu', 30)->nullable();
            $table->string('rccm', 40)->nullable();
            $table->string('capital', 80)->nullable();
            $table->string('devise', 20)->default('F CFA');
            $table->string('exercice', 4);
            $table->string('mention', 180)->nullable();
            $table->timestamps();
        });

        DB::table('parametres')->insert([
            'raison_sociale' => 'ASIBF SA',
            'sigle' => 'SGI',
            'devise' => 'F CFA',
            'exercice' => now()->format('Y'),
            'mention' => 'SGI-ASIBF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'actif']);
        });
    }
};
