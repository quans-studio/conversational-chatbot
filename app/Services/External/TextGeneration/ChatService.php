<?php

namespace App\Services\External\TextGeneration;

use App\Enums\TelegramUserMessages\MessageRole;
use App\Models\Telegram\TelegramUser;
use App\Models\Telegram\TelegramUserMessage;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Prism;
use Prism\Prism\Text\Response;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\SystemMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Throwable;

final class ChatService
{
    /**
     * Generate an AI response based on message history.
     *
     * @throws Throwable
     */
    public function generate(TelegramUser $user): string
    {
        $user->load(['character', 'script']);
        $systemMessage = $this->buildSystemMessage($user);
        $messages = $this->buildMessages($user);

        $response = $this->response($systemMessage, $messages);

        return $this->toUtf8($response->text);
    }

    /**
     * Build a system message for a character.
     *
     * @throws Throwable
     */
    private function buildSystemMessage(TelegramUser $user): SystemMessage
    {
        $character = $user->character;
        $script = $user->script;

        $characterTags = $this->toUtf8(
            $character->tags()
                ->pluck('name')
                ->implode(',')
        );

        /** @var string $categoryName */
        $categoryName = $character
            ->category
            ->name;

        $scriptDescription = $script->description;

        $scriptName = $this->toUtf8($script->tech_name);
        $scriptDescription = $this->toUtf8($scriptDescription);
        $scriptTechDescription = $this->toUtf8($script->tech_description);
        $scriptLimitations = $this->toUtf8($script->tech_limitations);
        $characterName = $this->toUtf8($character->tech_name);
        $characterPersonality = $this->toUtf8($character->tech_personality);
        $characterBio = $this->toUtf8($character->tech_biography);
        $characterVisual = $this->toUtf8($character->tech_visual_description);
        $characterAge = $character->age;
        $categoryName = $this->toUtf8($categoryName);

        $systemPrompt = view('ai.chat', [
            'characterName' => $characterName,
            'characterAge' => $characterAge,
            'characterTags' => $characterTags,
            'characterPersonality' => $characterPersonality,
            'characterBio' => $characterBio,
            'characterVisual' => $characterVisual,
            'categoryName' => $categoryName,
            'scriptName' => $scriptName,
            'scriptDescription' => $scriptDescription,
            'scriptTechDescription' => $scriptTechDescription,
            'scriptLimitations' => $scriptLimitations,
            'language' => $user->language->name,
        ])->render();

        return new SystemMessage($this->toUtf8($systemPrompt));
    }

    /**
     * Build the message list.
     */
    private function buildMessages(TelegramUser $user): array
    {
        return $user->messages()
            ->where('session', $user->current_session)
            ->orderBy('created_at', 'desc')
            ->limit(config('mistral.limit'))
            ->get()
            ->sortBy('created_at')
            ->values()
            ->map(function (TelegramUserMessage $message) {
                return match ($message->role) {
                    MessageRole::Bot => new AssistantMessage($this->toUtf8($message->content)),
                    MessageRole::User => new UserMessage($this->toUtf8($message->content)),
                    default => null
                };
            })
            ->filter()
            ->toArray();
    }

    private function response(SystemMessage $systemMessage, array $messages): Response
    {
        return Prism::text()
            ->using(Provider::Mistral, 'mistral-large-latest')
            ->withSystemPrompt($systemMessage)
            ->usingTemperature(config('mistral.temperature'))
            ->withClientOptions([
                'timeout' => config('mistral.timeout'),
            ])
            ->withClientRetry(config('mistral.retry'), config('mistral.retry_interval'))
            ->withMessages($messages)
            ->asText();
    }

    /**
     * Safely convert a string to UTF-8.
     */
    private function toUtf8(string $string): string
    {
        return mb_convert_encoding($string, 'UTF-8', 'UTF-8');
    }
}
