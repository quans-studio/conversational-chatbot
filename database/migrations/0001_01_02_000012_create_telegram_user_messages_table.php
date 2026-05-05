<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('telegram_user_messages', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_user_id')
                ->index()
                ->constrained('telegram_users')
                ->cascadeOnDelete();
            $table->foreignId('character_id')
                ->index()
                ->constrained('characters')
                ->cascadeOnDelete();
            $table->foreignId('script_id')
                ->index()
                ->constrained('scripts')
                ->cascadeOnDelete();
            $table->uuid('session');
            $table->string('role');
            $table->text('content')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_user_messages');
    }
};
