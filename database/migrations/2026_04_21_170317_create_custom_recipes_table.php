<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_recipes', function (Blueprint $table) {
            $table->id();
            $table->string('created_by_session_id')->nullable()->index();
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('cook_minutes')->nullable();
            $table->string('difficulty')->default('Vidēji');
            $table->string('image_url')->nullable();
            $table->json('ingredients');
            $table->json('steps');
            $table->json('tips')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_recipes');
    }
};
