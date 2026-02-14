<?php

namespace MPtripe;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;

class Client
{
    private $client;
    private $apiKey;

    // Resources
    public $integrations;
    public $products;
    public $checkout;
    public $customers;
    public $payments;
    public $subscriptions;

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
        $baseUrl = Constants::DEFAULT_BASE_URL;

        $this->client = new GuzzleClient([
            'base_uri' => $baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'User-Agent' => Constants::USER_AGENT,
            ]
        ]);

        // Initialize Resources
        $this->integrations = new Resources\Integrations($this);
        $this->products = new Resources\Products($this);
        $this->checkout = new Resources\Checkout($this);
        $this->customers = new Resources\Customers($this);
        $this->payments = new Resources\Payments($this);
        $this->subscriptions = new Resources\Subscriptions($this);
    }

    /**
     * @throws GuzzleException
     */
    public function request($method, $uri, $options = [])
    {
        $response = $this->client->request($method, $uri, $options);
        return json_decode($response->getBody(), true);
    }
}
