# Character Chatbot (Infrastructure Demo)

This repository is a **backend infrastructure demo** for a character-driven chatbot.
It focuses on the **plumbing and runtime flow** (Telegram webhook → persistence → queue job → LLM call → reply).

## What the code does

### Telegram bot message pipeline

Incoming Telegram updates are accepted via a webhook endpoint and processed as follows:
- **Webhook** receives the update and validates it with middleware (private chat only, secret token check, etc.).
- **User binding**: a `TelegramUser` record is created/loaded for the update sender.
- **Dispatch**: text messages are enqueued (or handled synchronously depending on configuration).
- **LLM generation**:
  - Load the selected `Character` and `Script` (scenario).
  - Build a **system prompt** from the character + scenario data (template: `resources/views/ai/chat.blade.php`).
  - Collect the current chat session history from `TelegramUserMessage`.
  - Call the LLM via `prism-php/prism` (Mistral provider).
- **Reply** is sent back to Telegram and persisted to the database.

### Minimal HTTP API

The project exposes a minimal read-only API:
- `GET /api/v1/characters` — list characters
- `GET /api/v1/characters/{id}` — show character details (including available scripts)

## Core domain model (high-level)

- **Characters** (`Character`): personality, biography, visual description, tags, and relations.
- **Scripts** (`Script`): scenario name, description, start message, limitations.
- **Telegram users** (`TelegramUser`): Telegram ID, chosen character + script + current session.
- **Messages** (`TelegramUserMessage`): user/bot chat history per session.

## Technology stack

- **Language/runtime**: PHP 8.4
- **Framework**: Laravel 12
- **Database**: PostgreSQL
- **Cache/Queue backend**: Redis
- **Telegram**: `irazasyed/telegram-bot-sdk`
- **LLM integration**: `prism-php/prism` (Mistral provider)
- **Containers**: Docker / docker-compose

## Local setup

### Prerequisites
- Docker + docker-compose

### Run

1. Create environment file:

```bash
cp .env.example .env
```

2. Start containers:

```bash
make up
```

3. Install dependencies and initialize the app (inside the `fpm` container):

```bash
composer install
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
```

## Configuration (environment variables)

### Telegram bot

Required:

```dotenv
TELEGRAM_BOT_TOKEN=
TELEGRAM_WEBHOOK_URL=
TELEGRAM_SECRET_TOKEN=
```

Optional:

```dotenv
TELEGRAM_DEBUG_MODE=true
TELEGRAM_QUEUE=true
```

### LLM (Mistral)

```dotenv
MISTRAL_API_KEY=
```

## Code map (where to look)

- **System prompt template**: `resources/views/ai/chat.blade.php`
- **LLM call + message history**: `app/Services/External/TextGeneration/ChatService.php`
- **Telegram webhook handler**: `app/Support/Telegram/Services/TelegramHandler.php`
- **Message job (enqueue + reply)**: `app/Jobs/LLM/MessageJob.php`
- **Characters API routes**: `routes/api.php`, `routes/api/v1/characters.php`

