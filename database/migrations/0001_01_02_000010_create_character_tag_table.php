<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('character_tag', static function (Blueprint $table) {
            $table->foreignId('character_id')
                ->index()
                ->constrained('characters')
                ->cascadeOnDelete();

            $table->foreignId('tag_id')
                ->index()
                ->constrained('tags')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('character_tag');
    }
};
