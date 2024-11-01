<!DOCTYPE html>
<html>
<head>
    <title>Verify Your Email</title>
</head>
<body>
    <h1>Hello, {{ $user->full_name }}</h1>
    
    <p>Your verification code is: {{ $code }}</p>
    <p>Your token is: {{ $token }}</p>
    <p>Please click the link below to verify your email:</p>
    <a href="{{ url('/api/auth/verify?code=' . $code . '&user_id=' . $user->id) }}">Verify Email</a>
</body>
</html>