<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use App\Models\token;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

use App\Events\{
  VerifyUserEvent,
  ForgotPassword,
  Verify2FA
};
use App\Traits\{
  FileHandlerTrait,
  ApiResponseHandlerTrait,
  generateCodeTrait
};
class CheckVerificationCodeLimit
{
  use generateCodeTrait,
  ApiResponseHandlerTrait;
  
  
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
{
  
    $email = $request->email;

    // تحقق من وجود البريد الإلكتروني
    if (is_null($email) || $email =='') {
      
        return response()->json(['error' => 'Email address is required.'], 400);
    }
    $user = User::where('email', $email)->first();

    if (!$user) {
        return $this->errorResponse('User not found', 400);
    }
    if ($user->email_verified) {
        return $this->errorResponse('Email is confirmed, no need to confirm', 400);
    }
    
   $ipAddress = request()->ip();
  
    $cacheKey = 'verification_code_count_' . $ipAddress;
    
    $cacheTimeKey = 'verification_code_time_' . $ipAddress;

    $codeCount = Cache::get($cacheKey, 0);

    $lastSentTime = Cache::get($cacheTimeKey, now());

    if ($lastSentTime->diffInMinutes(now()) < 10 && $codeCount >= 2) {
        return response()->json('You can only request a verification code twice every 10 minutes.', 429);
    }
  $code = $this->generateCode();
  
    Cache::put($ipAddress, $code, 180);
    
    Cache::put($cacheKey, $codeCount + 1, 600);   
    Cache::put($cacheTimeKey, now(), 600);   

    $token = $user->createToken('myapptoken', ['*'], Carbon::now()->addMinutes(20))->plainTextToken;
    token::create([
            'user_id'=>$user->id,'token'=>$token
            ]);
            

    event(new VerifyUserEvent($user, $code, $token));

    // تابع إلى الخطوة التالية في السلسلة
    return $next($request);
}
}
