<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('telegram_users', static function (Blueprint $table) {
            $table->id();
            $table->string('telegram_id')
                ->unique();
            $table->foreignId('character_id')
                ->nullable()
                ->index()
                ->constrained('characters')
                ->nullOnDelete();
            $table->foreignId('script_id')
                ->nullable()
                ->index()
                ->constrained('scripts')
                ->nullOnDelete();
            $table->uuid('current_session')
                ->nullable()
                ->unique();
            $table->string('language');
            $table->boolean('is_age_verified');
            $table->boolean('is_blocked');
            $table->boolean('is_message_generate');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_users');
    }
};
