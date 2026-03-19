<!DOCTYPE html>
<html>
<head>
    <title>ResetPassword</title>
</head>
<body>
    <h1>Hello, {{ $user->full_name }}</h1>
    
    <p>Your verification code is: {{ $code }}</p>

    <p>Please click the link below to Reset Password:</p>
    <a href="{{ url('/api/auth/verifyResetCode?code=' . $code . '&user_id=' . $user->id) }}">ResetPassword</a>
</body>
</html>