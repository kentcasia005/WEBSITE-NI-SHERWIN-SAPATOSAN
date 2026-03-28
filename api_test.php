<?php

require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();

try {
    $response = $client->request('GET', 'https://jsonplaceholder.typicode.com/todos/1');
    
    echo "<h1>Konektado na ang Composer API!</h1>";
    echo "<pre>" . $response->getBody() . "</pre>";
    
} catch (\Exception $e) {
    echo "Naay error sa pagkonektar: " . $e->getMessage();
}
