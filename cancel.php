<!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .message-box {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 400px;
        }
        .message-box h2 {
            color: #dc3545; /* red for cancelled */
            margin-bottom: 15px;
        }
        .message-box p {
            font-size: 16px;
            margin-bottom: 25px;
        }
        .message-box a {
            display: inline-block;
            padding: 10px 25px;
            background: #6772e5;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .message-box a:hover {
            background: #5469d4;
        }
    </style>
</head>
<body>

<div class="message-box">
    <h2>Payment Cancelled</h2>
    <p>You may try again.</p>
    <a href="products.php">Back to Products</a>
</div>

</body>
</html>
