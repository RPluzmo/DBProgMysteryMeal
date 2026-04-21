<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorite_recipes', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->string('recipe_key');
            $table->string('source', 50);
            $table->string('title');
            $table->string('image_url')->nullable();
            $table->unsignedInteger('cook_minutes')->nullable();
            $table->json('payload');
            $table->timestamps();

            $table->unique(['session_id', 'recipe_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorite_recipes');
    }
};
