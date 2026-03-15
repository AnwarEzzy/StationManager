<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chargement', function (Blueprint $table) {
            $table->id();
            $table->string('cin');
            $table->foreign('cin')->references('cin')->on('pompistes');
            $table->string('immatriculation');
            $table->foreign('immatriculation')->references('immatriculation')->on('voiture');
            $table->unsignedBigInteger('idReservoir');
            $table->foreign('idReservoir')->references('id')->on('reservoirs');
            $table->integer('qteCharge');
            $table->decimal('prix');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chargement');
    }
};
