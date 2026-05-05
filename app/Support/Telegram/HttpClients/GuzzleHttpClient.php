<?php

namespace App\Support\Telegram\HttpClients;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Telegram\Bot\HttpClients\GuzzleHttpClient as BaseGuzzleHttpClient;

class GuzzleHttpClient extends BaseGuzzleHttpClient
{
    public function __construct(?ClientInterface $client = null)
    {
        parent::__construct($client);

        $this->client = $client ?? app(Client::class);
    }
}
