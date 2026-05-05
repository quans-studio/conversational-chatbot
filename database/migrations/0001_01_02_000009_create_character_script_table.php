<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('character_script', static function (Blueprint $table) {
            $table->foreignId('character_id')
                ->index()
                ->constrained('characters')
                ->cascadeOnDelete();

            $table->foreignId('script_id')
                ->index()
                ->constrained('scripts')
                ->cascadeOnDelete();

            $table->boolean('is_recommended')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('character_script');
    }
};
