<!DOCTYPE html>
<html>
<head>
    <title>ResetPassword</title>
</head>
<body>
    <h1>Hello, {{ $user->full_name }}</h1>
    
    <p>Your verification code is: {{ $code }}</p>

   
    <a href="{{ url('/api/auth/ConfirmLogin?code=' . $code . '&user_id=' . $user->id) }}">Confirm Login</a>
</body>
</html>