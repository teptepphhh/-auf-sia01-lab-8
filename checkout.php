<?php

require 'vendor/autoload.php';

$config = require 'config.php';

\Stripe\Stripe::setApiKey($config['secret_key']);

$product_id = $_POST['product_id'];

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'usd',
            'product' => $product_id,
            'unit_amount' => 1000,
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => 'http://localhost/stripe-php-app/success.php',
    'cancel_url' => 'http://localhost/stripe-php-app/cancel.php',
]);

header("Location: " . $session->url);
exit;
