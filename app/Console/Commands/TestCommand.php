<?php

namespace App\Console\Commands;

use App\Support\Commands\Concerns\HasDebug;
use Illuminate\Console\Command;

class TestCommand extends Command
{
    use HasDebug;

    protected $signature = 'tc';

    protected $description = 'Test command';

    public function handle(): void
    {
        $this->startTime();

        $this->endTime();
        $this->dumpMemory();
    }
}
