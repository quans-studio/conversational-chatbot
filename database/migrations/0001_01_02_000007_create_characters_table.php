<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('characters', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->index()
                ->constrained('categories')
                ->cascadeOnDelete();
            $table->string('tech_name')->unique();
            $table->jsonb('name');
            $table->unsignedTinyInteger('age');
            $table->text('tech_personality');
            $table->text('tech_biography');
            $table->text('tech_visual_description');
            $table->boolean('is_visible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
