<?php

namespace App\Services;

use App\Enums\System\LanguageType;
use App\Models\Language;
use Illuminate\Support\Facades\Config;
use RuntimeException;

final class LanguageManager
{
    private static ?self $instance = null;

    private LanguageType $language;

    public function __construct()
    {
        $language = Language::query()
            ->where('is_visible', true)
            ->firstWhere('is_default', true);

        if ($language instanceof Language) {
            $this->language = $language->code;

            return;
        }

        $locale = Config::string('app.fallback_locale');
        $lang = LanguageType::tryFrom($locale);

        $this->language = $lang ?: LanguageType::English;
    }

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self;
        }

        return self::$instance;
    }

    public function __clone()
    {
    }

    public function __wakeup()
    {
        throw new RuntimeException('Cannot unserialize singleton');
    }

    public function getLanguage(): LanguageType
    {
        return $this->language;
    }
}
