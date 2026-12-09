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
        Schema::table('users', function (Blueprint $table) {
            $table->string('prenom')->nullable()->after('name');
            $table->string('telephone')->nullable()->after('email');
            $table->enum('role', ['secretaire', 'medecin', 'administrateur'])
                  ->default('secretaire')->after('telephone');
            $table->boolean('actif')->default(true)->after('role');
            $table->string('numero_licence')->nullable()->after('actif');
            $table->boolean('valide')->default(false)->after('numero_licence');
            $table->foreignId('specialite_id')->nullable()
                  ->after('valide')->constrained('specialites')->nullOnDelete();
        });
    }
    
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['specialite_id']);
            $table->dropColumn(['prenom', 'telephone', 'role', 'actif',
                                'numero_licence', 'valide', 'specialite_id']);
        });
    }

    
};
