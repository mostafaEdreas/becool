<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body>
    <h2>Dear {{ $order->user->name }},</h2>
    <p>Thank you for your order!</p>
    <p>Order number: <strong>{{ $order->number }}</strong></p>
    <p>Total: <strong>{{ $order->total_price }} EGP</strong></p>
    <p>We will process your order shortly.</p>
</body>
</html>
