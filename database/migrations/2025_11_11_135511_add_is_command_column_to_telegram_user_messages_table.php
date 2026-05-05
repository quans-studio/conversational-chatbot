<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('telegram_user_messages', static function (Blueprint $table) {
            $table->foreignId('character_id')
                ->nullable()
                ->change();
            $table->foreignId('script_id')
                ->nullable()
                ->change();

            $table->uuid('session')->nullable()->change();

            $table->boolean('is_command')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('telegram_user_messages', static function (Blueprint $table) {
            $table->dropColumn('is_command');
        });
    }
};
