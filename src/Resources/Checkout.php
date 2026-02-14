<?php

namespace MPtripe\Resources;

use MPtripe\Client;

class Checkout
{
    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function create($integrationId, $data)
    {
        return $this->client->request('POST', "/integrations/{$integrationId}/checkout", [
            'json' => $data
        ]);
    }
}
