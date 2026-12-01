<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ASSURANCES.
     */
    public function up(): void
    {
        Schema::create('assurances', function (Blueprint $table) {
            $table->id();
            $table->string('num_police_assurance', 50)->nullable();
            $table->dateTime('date_effet')->nullable();
            $table->dateTime('date_echeance')->nullable();
            $table->string('destination', 50)->nullable();
            $table->string('ville', 50)->nullable();
            $table->string('etat_alert', 50)->nullable()->default('VRAI');
            $table->string('etat_conf', 50)->nullable()->default('FAUX');
            $table->string('observation', 50)->nullable();
            $table->decimal('montant', 18, 4)->nullable();
            $table->string('etat_assu', 50)->nullable()->default('NON_VALIDER');
            $table->string('id_user', 50)->nullable();
            $table->string('num_vehi', 50)->nullable();
            $table->string('num_marche', 50)->nullable();
            $table->string('matri_emp', 50)->nullable();
            $table->string('matri_fsseur', 25)->nullable();
            $table->decimal('num_type', 38, 0)->nullable();
            $table->string('update_user', 50)->nullable();
            $table->dateTime('update_date')->nullable();
            $table->string('rupture_user', 50)->nullable();
            $table->dateTime('rupture_date')->nullable();
            $table->string('is_active', 50)->nullable()->default('faux');
            $table->dateTime('date_insert')->nullable()->useCurrent();
            $table->string('user_validate', 50)->nullable();
            $table->dateTime('validate_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assurances');
    }
};
