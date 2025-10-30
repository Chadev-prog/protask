<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Propriétaire de la catégorie (l'utilisateur simple)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->string('slug')->unique();      // pour des URL propres (facultatif mais utile)
            $table->string('color', 7)->nullable(); // ex: #4A90E2
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false); // optionnel: public/privé
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
