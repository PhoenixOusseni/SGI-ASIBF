<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SINISTRES.
     */
    public function up(): void
    {
        Schema::create('sinistres', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_sinistre', 18, 4)->nullable();
            $table->string('lieu', 50)->nullable();
            $table->dateTime('date_sinistre')->nullable();
            $table->string('etat', 50)->nullable()->default('EN COURS');
            $table->decimal('montant', 18, 4)->nullable();
            $table->string('observation', 200)->nullable();
            $table->string('etat_conf', 50)->nullable()->default('FAUX');
            $table->string('num_police_assurance', 50)->nullable();
            $table->dateTime('date_insert')->nullable()->useCurrent();
            $table->string('user_insert', 50)->nullable();
            $table->string('is_active', 50)->nullable()->default('FAUX');
            $table->string('update_user', 50)->nullable();
            $table->dateTime('update_date')->nullable();
            $table->string('is_declare', 50)->nullable()->default('NON');
            $table->string('user_validate', 50)->nullable();
            $table->dateTime('validate_date')->nullable();
            $table->string('num_payement', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinistres');
    }
};
