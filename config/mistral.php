<?php

use App\Enums\System\LanguageType;

return [
    'model' => 'mistral-large-latest',
    'temperature' => 0.8,
    'language' => LanguageType::English->value,
    'limit' => 200,
    'timeout' => 90,
    'retry' => 2,
    'retry_interval' => 1000,
];
