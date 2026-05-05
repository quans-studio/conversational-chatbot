<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Commands\DumpMemory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (App::isProduction()) {
            return;
        }

        User::factory()->admin()->create();

        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            ScriptSeeder::class,
            CharacterSeeder::class,
        ]);

        DumpMemory::dumpMemory($this->command);
    }
}
