<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('telegram_users', static function (Blueprint $table) {
            $table->string('utm_source')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('telegram_users', static function (Blueprint $table) {
            $table->dropColumn('utm_source');
        });
    }
};
