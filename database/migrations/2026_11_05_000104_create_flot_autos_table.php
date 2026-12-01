<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FLOT_AUTOS.
     */
    public function up(): void
    {
        Schema::create('flot_autos', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_flot', 18, 4)->nullable();
            $table->string('libelle', 50)->nullable();
            $table->string('statut', 50)->nullable()->default('SUSPEND');
            $table->dateTime('debut')->nullable();
            $table->dateTime('fin')->nullable();
            $table->string('num_police_assurance', 50)->nullable();
            $table->string('is_active', 50)->nullable()->default('FAUX');
            $table->dateTime('date_insert')->nullable()->useCurrent();
            $table->string('user_insert', 50)->nullable();
            $table->string('update_user', 50)->nullable();
            $table->dateTime('update_date')->nullable();
            $table->string('user_validate', 50)->nullable();
            $table->dateTime('validate_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flot_autos');
    }
};
