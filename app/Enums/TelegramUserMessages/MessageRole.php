<?php

namespace App\Enums\TelegramUserMessages;

enum MessageRole: string
{
    case User = 'user';
    case Bot = 'bot';
    case System = 'system';
}
