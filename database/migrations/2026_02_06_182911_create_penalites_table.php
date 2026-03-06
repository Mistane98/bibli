<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penalites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('emprunt_id')->constrained('emprunts')->onDelete('cascade');
            $table->integer('montant')->default(0);
            $table->enum('statut', ['non_paye', 'paye'])->default('non_paye');
            $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('penalites');
    }
};
