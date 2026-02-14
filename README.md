# MPtripe PHP Library

La librería oficial de PHP para la API de MPtripe.

## Instalación

```bash
composer require mptripe/mptripe-php
```

## Uso Básico

```php
<?php

require 'vendor/autoload.php';

use MPtripe\Client;

$mptripe = new Client('mpt_...'); // Tu API Key

// 1. Listar integraciones para obtener el ID
$integrations = $mptripe->integrations->list();
$integrationId = $integrations[0]['id'];

// 2. Listar productos de esa integración
$products = $mptripe->products->list($integrationId);
print_r($products);
```

## Recursos Soportados

*   `$mptripe->integrations`
    *   `->list()`
    *   `->retrieve($id)`
*   `$mptripe->products`
    *   `->list($integrationId)`
    *   `->retrieve($integrationId, $productId)`
*   `$mptripe->plans`
    *   `->list($integrationId)`
    *   `->retrieve($integrationId, $planId)`
*   `$mptripe->subscriptions`
    *   `->list($integrationId)`
    *   `->retrieve($integrationId, $subscriptionId)`
    *   `->cancel($integrationId, $subscriptionId)`

## Requisitos

*   PHP 7.4+
*   ext-json
