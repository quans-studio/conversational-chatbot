<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;
use App\Models\Tag;
use Telegram\Bot\FileUpload\InputFile;

final class TelegramInfoMessage extends TelegramMessage
{
    protected bool $isStartMessage = false;

    public function startMessage(): self
    {
        $this->isStartMessage = true;

        return $this;
    }

    protected function parameters(): array
    {
        $this->user->load([
            'character',
            'character.tags',
            'character.mainImage',
            'script',
        ]);

        $lang = $this->user->language->value;

        $mainImage = $this->user->character->mainImage;

        $character = $this->user->character->getTranslationWithFallback('name', $lang);
        $tags = $this->user->character->tags
            ->map(function (Tag $tag) use ($lang): ?string {
                return $tag->getTranslationWithFallback('name', $lang);
            })
            ->implode(', ');
        $script = $this->user->script->getTranslationWithFallback('name', $lang);
        $description = $this->user->script->getTranslationWithFallback('description', $lang);

        $replace = [
            'character' => $character,
            'tags' => $tags,
            'script' => $script,
            'description' => $description,
        ];

        if ($this->isStartMessage) {
            $text = $this->localization(LocalizationKey::InfoStartMessage, array_merge($replace, [
                'startMessage' => $this->user->script->getTranslationWithFallback('start_message', $lang),
            ]));
        } else {
            $text = $this->localization(LocalizationKey::InfoMessage, $replace);
        }

        $replyMarkup = [];

        if (!$this->isStartMessage) {
            $replyMarkup['reply_markup'] = $this->keyboard()
                ->row(array_merge(
                    $this->backKeyboard(),
                    $this->hideKeyboard(),
                ));
        }

        if ($mainImage) {
            $file = InputFile::create($mainImage->getPath());

            return array_merge(
                [
                    'photo' => $file,
                    'caption' => $text,
                ],
                $replyMarkup,
            );
        }

        return array_merge(['text' => $text], $replyMarkup);
    }
}
