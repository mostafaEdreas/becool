<!DOCTYPE html>
<html>
<head>
    <title>{{env('APP_NAME')}}</title>
</head>
<body>
    <h2>Hello {{ $data['name'] }},</h2>
    <p>A password has been created for you. Please use it to follow your order!</p>
    <p> <strong> {{ $data['password'] }} </strong> </p>
    <p>Thank you for your trust in our service.!</p>
</body>
</html>
