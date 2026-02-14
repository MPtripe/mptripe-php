<?php

namespace MPtripe\Resources;

use MPtripe\Client;

class Integrations
{
    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function list()
    {
        return $this->client->request('GET', '/integrations');
    }


}
