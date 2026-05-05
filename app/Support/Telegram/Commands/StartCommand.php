<?php

namespace App\Support\Telegram\Commands;

use App\Support\Telegram\Services\Messages\TelegramInfoMessage;
use App\Support\Telegram\Services\Messages\TelegramStartMessage;
use App\Support\Telegram\Services\UTMService;
use Illuminate\Support\Arr;

final class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['new'];

    protected string $description = 'Start new chat';

    protected string $pattern = '{entity}';

    public function handle(): void
    {
        $bool = $this->handleEntity($this->argument('entity', ''));

        if ($bool) {
            TelegramInfoMessage::make($this->getUser())
                ->startMessage()
                ->run();
        } else {
            TelegramStartMessage::make($this->getUser())
                ->addHideButton("hide {$this->getMessageId()}")
                ->command("/{$this->name}", $this->getMessageId())
                ->run();
        }
    }

    private function handleEntity(string $entity): bool
    {
        $entities = UTMService::make($entity)->entities();

        $user = $this->getUser();

        if ($user->utm_source) {
            unset($entities['utm_source']);
        }

        $user->update($entities);

        return Arr::hasAll($entities, ['character_id', 'script_id', 'current_session']);
    }
}
