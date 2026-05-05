<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('scripts', static function (Blueprint $table) {
            $table->id();
            $table->string('tech_name')->unique();
            $table->jsonb('name');
            $table->jsonb('description');
            $table->jsonb('start_message');
            $table->text('tech_description');
            $table->text('tech_limitations');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scripts');
    }
};
