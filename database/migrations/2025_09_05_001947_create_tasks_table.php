<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Lien avec l'utilisateur
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Lien avec la catégorie
            $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete();

            // Champs principaux
            $table->string('title');                  // titre de la tâche
            $table->text('description')->nullable();  // description
            $table->date('due_date')->nullable();     // date limite
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium'); // priorité
            $table->enum('status', ['todo', 'in_progress', 'done'])->default('todo'); // état
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
