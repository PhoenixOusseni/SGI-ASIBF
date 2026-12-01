<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.STATIONS.
     */
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('nom_sta', 10)->nullable();
            $table->string('lieu_sta', 45)->nullable();
            $table->bigInteger('qte_stock_carb')->nullable();
            $table->bigInteger('seuil_appro')->nullable();
            $table->string('type_station', 20)->nullable()->default('ORDINAIRE');
            $table->string('pays', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
