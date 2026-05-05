<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('telegram_user_messages', static function (Blueprint $table) {
            $table->string('telegram_message_id')->nullable()->after('script_id');
        });
    }

    public function down(): void
    {
        Schema::table('telegram_user_messages', static function (Blueprint $table) {
            $table->dropColumn('telegram_message_id');
        });
    }
};
