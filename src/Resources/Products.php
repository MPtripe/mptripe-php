<?php

namespace MPtripe\Resources;

use MPtripe\Client;

class Products
{
    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function list($integrationId)
    {
        return $this->client->request('GET', "/integrations/{$integrationId}/products/list");
    }


}
