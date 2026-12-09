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
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->string('matricule')->unique();
        $table->string('nom');
        $table->string('prenom');
        $table->unsignedSmallInteger('age_estime')->nullable();
        $table->date('date_naissance')->nullable();
        $table->enum('sexe', ['M', 'F'])->nullable();
        $table->string('telephone_whatsapp')->nullable();
        $table->string('adresse')->nullable();
        $table->foreignId('organisme_id')->nullable()
              ->constrained('organismes')->nullOnDelete();
        $table->string('numero_assure')->nullable();
        $table->foreignId('cree_par')->nullable()
              ->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
