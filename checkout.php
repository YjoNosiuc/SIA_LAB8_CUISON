<?php
require 'vendor/autoload.php';
$config = require 'config.php';

use GuzzleHttp\Client;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['product_id'])) {
    header("Location: products.php");
    exit;
}

$client = new Client();
$productId = $_POST['product_id'];

try {
    // 1. Create the Checkout Session
    $response = $client->request('POST', 'https://api.stripe.com/v1/checkout/sessions', [
        'auth' => [$config['secret_key'], ''],
        'form_params' => [
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'php', // You can change this to 'usd'
                    'unit_amount' => 100000, // Amount in cents (e.g., 100000 = 1,000.00)
                    'product' => $productId,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => 'http://localhost:8000/success.php?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'http://localhost:8000/cancel.php',
        ]
    ]);

    $session = json_decode($response->getBody(), true);

    // 2. Redirect the user to Stripe's hosted checkout page
    header("Location: " . $session['url']);
    exit;

} catch (Exception $e) {
    echo "Checkout Error: " . $e->getMessage();
}