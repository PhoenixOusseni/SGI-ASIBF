<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.EQUIPES.
     */
    public function up(): void
    {
        Schema::create('equipes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numeq')->nullable();
            $table->text('nom_eq')->nullable();
            $table->char('matri_chefeq', 30)->nullable();
            $table->string('nom_chefeq', 80)->nullable();
            $table->text('prenom_chefeq')->nullable();
            $table->char('matri_adjeq', 30)->nullable();
            $table->string('nom_adjeq', 80)->nullable();
            $table->string('prenom_adjeq', 50)->nullable();
            $table->string('section_eq', 240)->nullable();
            $table->string('desactive', 1)->nullable()->default('0');
            $table->string('observations', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipes');
    }
};
