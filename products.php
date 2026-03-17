<?php
require 'vendor/autoload.php';

$config = require 'config.php';

\Stripe\Stripe::setApiKey($config['secret_key']);

$products = \Stripe\Product::all(['limit' => 10]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        .product {
            background: #fff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .product h3 {
            margin: 0;
        }
        .buy-btn {
            margin-top: 10px;
            padding: 8px 15px;
            background: #6772e5;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .buy-btn:hover {
            background: #5469d4;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Products</h1>

    <?php foreach ($products->data as $product): ?>
        <div class="product">
            <h3><?= $product->name ?></h3>
            <p><?= $product->description ?></p>

            <form action="checkout.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                <button class="buy-btn" type="submit">Buy</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
