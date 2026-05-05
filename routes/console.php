<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sanctum:prune-expired --hours=0')->everyFifteenMinutes();
Schedule::command('sanctum:prune-refresh-expired --hours=0')->hourly();
// Schedule::command('model:prune')->everySixHours();
