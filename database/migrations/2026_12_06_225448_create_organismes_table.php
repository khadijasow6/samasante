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
    Schema::create('organismes', function (Blueprint $table) {
        $table->id();
        $table->string('nom')->unique();
        $table->enum('type', ['ipm', 'assurance'])->default('ipm');
        $table->decimal('taux_prise_en_charge', 5, 2)->default(80);
        $table->boolean('actif')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organismes');
    }
};
