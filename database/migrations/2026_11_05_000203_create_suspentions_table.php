<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SUSPENTIONS.
     */
    public function up(): void
    {
        Schema::create('suspentions', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_suspention', 18, 4)->nullable();
            $table->dateTime('date_suspension')->nullable();
            $table->dateTime('date_reprise_previsionnelle')->nullable();
            $table->dateTime('date_reprise_effective')->nullable();
            $table->string('observation', 200)->nullable();
            $table->string('etat_conf', 50)->nullable()->default('FAUX');
            $table->string('num_police_assurance', 50)->nullable();
            $table->string('is_active', 30)->nullable()->default('FAUX');
            $table->dateTime('date_insert')->nullable()->useCurrent();
            $table->string('user_insert', 50)->nullable();
            $table->string('update_user', 50)->nullable();
            $table->dateTime('update_date')->nullable();
            $table->string('user_validate', 50)->nullable();
            $table->dateTime('validate_date')->nullable();
            $table->string('suspention_etat', 50)->nullable()->default('NON_VALIDER');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suspentions');
    }
};
