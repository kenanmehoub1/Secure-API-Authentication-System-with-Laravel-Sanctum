<!DOCTYPE html>
<html>
<head>
    <title>Verify Your Email</title>
</head>
<bo
dy>
    <h1>Hello, {{ $user->full_name }}</h1>
    
  
    
    <p>Please click the link below to verify your email:</p>
    <a href="{{ url('/api/auth/verify?code=' . $code . '&user_id=' . $user->id.'&token='.$token) }}">Verify Email</a>
</body>
</html>