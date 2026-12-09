<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('cree_par')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_rdv');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->enum('type', ['consultation', 'suivi'])->default('consultation');
            $table->enum('statut', ['programme', 'en_attente', 'en_cours', 'termine', 'annule'])->default('programme');
            $table->boolean('urgent')->default(false);
            $table->string('motif')->nullable();
            $table->string('lien_visio')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};