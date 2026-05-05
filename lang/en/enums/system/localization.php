<?php

use App\Enums\System\LocalizationKey;

return [
    'view_button' => 'Show',
    'back_button' => 'Back',
    'hint_button' => 'Hide',
    'start_button' => 'Start chat',
    'restart_button' => 'Restart',
    'age_button' => 'Continue',
    'support_button' => 'Support',
    'help_button' => 'Help',

    'unknow_character_message' => 'Character not selected',
    'unknow_message' => 'The bot can only process text messages.',

    'start_message' => 'Click <b>Start</b> to choose a character and a scenario, then continue the story through regular messages.',
    'restart_message' => 'Ready to restart the chat with the same settings from scratch?',

    'help_message' => <<<'TXT'
    Communication

    You start a conversation with a character and continue it through regular messages. The bot responds in-character and keeps the story consistent.

    If something goes wrong

    If an error occurs or you encounter an unclear situation, contact support. We’ll help you figure it out and advise what to do next.
    TXT,

    'age_message' => 'You must be at least 18 years old to use this bot. By proceeding, you agree to the Terms of Use and Privacy Policy.',

    'support_message' => <<<'TXT'
    Need help or something isn’t working as expected?

    Contact us — :supportUsername

    We’ll look into it and let you know what to do next.

    Support will assist with:
    • technical issues
    • account access
    • features and settings

    We’re here if you need us.
    TXT,

    'info_message' => <<<'TXT'
    <b>Character:</b> :character
    <blockquote>:tags</blockquote>
    <b>Story:</b> :script
    <blockquote>:description</blockquote>
    TXT,

    'info_start_message' => <<<'TXT'
    <b>Character:</b> :character
    <blockquote>:tags</blockquote>
    <b>Story:</b> :script
    <blockquote>:description</blockquote>

    :startMessage

    Reply below.
    TXT,

    'loading_message' => '<b>Almost ready!</b> Generation usually takes up to 15 seconds.',

    'blocked_message' => 'Your account has been blocked. Please contact support — :supportUsername',

    'language_message' => <<<'TXT'
    <b>Current language: :currentLang.</b>
    Want to switch? Use /lang, to open the language menu.

    When you change the language, <b>new chats you start with /new, will use the selected language</b>. Existing chats will keep their current language settings.
    TXT,

    LocalizationKey::TypingMessage->value => '<i>Typing...</i>',
];
