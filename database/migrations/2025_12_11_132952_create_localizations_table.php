<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('localizations', static function (Blueprint $table) {
            $table->id();

            $table->string('key')->unique();
            $table->jsonb('value');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('localizations');
    }
};
