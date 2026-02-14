<?php

namespace MPtripe\Resources;

use MPtripe\Client;

class Subscriptions
{
    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function createFree($integrationId, $data)
    {
        return $this->client->request('POST', "/integrations/{$integrationId}/subscriptions/free", [
            'json' => $data
        ]);
    }
}
