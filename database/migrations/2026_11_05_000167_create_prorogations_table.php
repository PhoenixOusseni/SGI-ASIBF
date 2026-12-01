<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PROROGATIONS.
     */
    public function up(): void
    {
        Schema::create('prorogations', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_prorogation', 18, 4)->nullable();
            $table->dateTime('date_prorogation')->nullable();
            $table->dateTime('date_effet')->nullable();
            $table->dateTime('date_echeance')->nullable();
            $table->string('etat_conf', 50)->nullable()->default('FAUX');
            $table->string('num_police_assurance', 50)->nullable();
            $table->dateTime('date_insert')->nullable()->useCurrent();
            $table->string('is_active', 50)->nullable()->default('VRAI');
            $table->string('user_insert', 50)->nullable();
            $table->string('update_user', 50)->nullable();
            $table->dateTime('update_date')->nullable();
            $table->string('user_validate', 50)->nullable();
            $table->dateTime('validate_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prorogations');
    }
};
