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
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
            $table->date('date_sortie')->nullable(false);
            $table->date('date_retour')->nullable();
            $table->string('commentaire')->nullable();
            $table->foreignId('emprunteur_id')->constrained('emprunters')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('livre_id')->constrained('livres')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
