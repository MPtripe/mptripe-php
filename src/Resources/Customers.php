<?php

namespace MPtripe\Resources;

use MPtripe\Client;

class Customers
{
    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function list($integrationId)
    {
        return $this->client->request('GET', "/integrations/{$integrationId}/customers");
    }
}
