<?php

namespace App\Enums\System;

enum LocalizationKey: string
{
    case ViewButton = 'view_button';
    case BackButton = 'back_button';
    case HintButton = 'hint_button';
    case StartButton = 'start_button';
    case RestartButton = 'restart_button';
    case AgeButton = 'age_button';
    case SupportButton = 'support_button';
    case HelpButton = 'help_button';

    case UnknowCharacterMessage = 'unknow_character_message';
    case UnknowMessage = 'unknow_message';

    case StartMessage = 'start_message';
    case RestartMessage = 'restart_message';
    case HelpMessage = 'help_message';
    case AgeMessage = 'age_message';
    case SupportMessage = 'support_message';
    case LoadingMessage = 'loading_message';
    case BlockedMessage = 'blocked_message';
    case InfoMessage = 'info_message';
    case InfoStartMessage = 'info_start_message';
    case LanguageMessage = 'language_message';
    case TypingMessage = 'typing_message';

    public function getLabel(): string
    {
        return __("enums/system/localization.{$this->value}");
    }

    /**
     * @return string[]
     */
    public function mergeTags(): array
    {
        return match ($this) {
            self::SupportMessage,
            self::BlockedMessage => [
                ':supportUsername',
            ],
            self::InfoMessage => [
                ':character',
                ':tags',
                ':script',
                ':description',
            ],
            self::InfoStartMessage => [
                ':character',
                ':tags',
                ':script',
                ':description',
                ':startMessage',
            ],
            self::LanguageMessage => [
                ':currentLang',
            ],

            default => [],
        };
    }
}
