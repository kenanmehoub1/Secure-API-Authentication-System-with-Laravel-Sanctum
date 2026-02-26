<?php

namespace App\Http\Controllers;

use Illuminate\Http\ {
    Request,
    Response,
    JsonResponse

};
use Illuminate\Support\Facades\ {
    Cache,
    Hash,
    Mail
};

use App\Http\Requests\ {
    registerRequest,
    verifyCodeRequest,
    LoginRequest,
    RequireEmailRequest
};

use App\Traits\ {
    FileHandlerTrait,
    ApiResponseHandlerTrait,
    generateCodeTrait
};
use App\Events\ {
    VerifyUserEvent,
    ForgotPassword,
    Verify2FA
};


use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Mail\SendOtpMail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\token;
use App\Http\Middleware\CheckVerificationCodeLimit;
use Carbon\Carbon;


class AuthController extends Controller
{

    use FileHandlerTrait,
    ApiResponseHandlerTrait,
    generateCodeTrait;


    public function register(registerRequest $request) {
        $fields = $request->validated();

        $profilePhoto = $request->file('profile_photo');

        $profilePhotoPath = $profilePhoto?->storeAs('profile_photo', $this->generateUniqueName($profilePhoto), 'public');

        // Create a new user
        $code = $this->generateCode();
        $user = User::create
        ([
            'full_name' => $fields['full_name'],
            'email' => $fields['email'],
            'phone_number' => $fields['phone_number'],
            'profile_photo' => $profilePhotoPath,
            'password' => Hash::make($fields['password']),
            'email_verification_code' => $code,
            'email_verified' => false,
        ]);

        if (is_null($user)) {
            return $this->errorResponse('User access error occurred.', 401);
        }

        $ipAddress = request()->ip();

        Cache::put($ipAddress, $code, 180);

        $token = $user->createToken('myapptoken', ['*'], Carbon::now()->addDays(3))->plainTextToken;

        //we built a database for token
        token::create([
            'user_id' => $user->id,
            'token' => $token,
            'expired_at' => Carbon::now()->addDays(3)
        ]);
        event(new VerifyUserEvent($user,$code, $token));

        return $this->successMessage('Your account has been registered to confirm your Gmail. Please check your email.', 200);
    }





    public function verifyEmailCode(verifyCodeRequest $request) {
        $request->validated();

        $user = User::find($request->user_id);

        if (!$user) {
            return $this->errorResponse('User not found.', 404);
        }

        $ipAddress = request()->ip();
        $cachedCode = Cache::get($ipAddress);

        if (!$cachedCode) {
            return $this->errorResponse('Verification code has expired.', 400);
        }

        if ($cachedCode !== $user->email_verification_code) {
            return $this->errorResponse('Invalid verification code.', 400);
        }

        $user->email_verified = true;
        $user->email_verification_code = null;
        $user->save();

        Cache::forget($ipAddress);
        $token=$request->token;
        if(!$token){
       return $this->errorResponse(
         'there are no kolen',400);   
        
        }
        
        return $this->successResponse(['token'=>$token], 'Email verified successfully!', 200);
    }





    public function ResendVerificationCode(Request $request) {

        /*
    الشرط موجود في ملف middleware CheckVerificationCodeLimit
    ......
    انشاء middleware
 تنشأه بهذا الامر
php artisan make:middleware CheckVerificationCodeLimit
ثم تضيفه الى ملف 
kernel 
الى قسم 

protected $middlewareAliases
وتعطيه اسم بهذا الشكل 
  'check.verification.limit' => \App\Http\Middleware\CheckVerificationCodeLimit::class,
وتضيفه الى اي راوت كما يلي
Route::post('/ResendVerificationCode', [AuthController::class, 'ResendVerificationCode'])->middleware('check.verification.limit');
ثم تدخل البه وتضع الشروط التي تريدها داخل دالة 
handle

    */

        return $this->successMessage('Please check your email to confirm your account.', 200);
    }






    public function login(LoginRequest $request) {
        $fields = $request->validated();
        $user = User::where(
            'email', $fields['email_or_number'])
        ->orWhere(
            'phone_number', $fields['email_or_number'])
        ->first();

        if (!$user || !Hash::check($fields['password'], $user->password)) {
            return $this->errorResponse('email ,number or password is wrong.', 401);
        }

        if ($user->email_verified == 0) {
            return $this->errorResponse('Email not verified. Please verify your email to log in.', 403);
        }
        $code = $this->generateCode();
        $ipAddress = request()->ip();
        Cache::put($ipAddress, $code, 180);

        event(new Verify2FA($user, $code));

        return $this->successMessage('Please check your email to confirm your login.', 200);
    }





    public function Verify2FaCode(VerifyCodeRequest $request) {
        $request->validated();

        $user = User::find($request->user_id);


        if (!$user) {
            return $this->errorResponse('User not found.', 404);
        }

        $ipAddress = request()->ip();
        $cachedCode = Cache::get($ipAddress);

        if (!$cachedCode) {
            return $this->errorResponse('Verification code has expired.', 400);
        }

        if ($cachedCode !== $request->code) {
            return $this->errorResponse('Invalid verification code.', 400);
        }



        Cache::forget($ipAddress);

        return $this->successResponse($user, 'You have successfully logged in.', 200);
    }




    public function refreshToken(RequireEmailRequest $request): JsonResponse
    {
        $x = $request->validated();
        $user = User::where('email', $x['email'])->first();

        if (!$user) {
            return $this->errorResponse('User not found', 400);
        }


        $newToken = $user->createToken('myapptoken', ['*'], Carbon::now()->addMinutes(20))->plainTextToken;


        token::where('user_id', $user->id)->update(['token' => $newToken]);

        return $this->successResponse(['token' => $newToken], 'Token refreshed successfully', 201);
    }





    public function logout(Request $request) {
        auth()->user()->tokens()->delete();
        return $this->successMessage('you logged out successfully', 200);
    }






    public function ForgotPassword(RequireEmailRequest $request) {
        $x = $request->validated();
        /*
        we used here "where" to search for the user by "email"
        we canct use "find" to search for the user by "email"
         because "find" just used with "id" and we can't use with "email or name...etc"
        */
        $user = User::where('email', $x['email'])->first();

        if (!$user) {
            return $this->errorResponse('User not found', 400);
        }
        $code = $this->generateCode();
        $ipAddress = request()->ip();

        Cache::put($ipAddress, $code, 180);
        event(new ForgotPassword($user, $code));
        return $this->successMessage('Password reset code has been sent to your email.', 200);
    }






    public function ResetPassword(VerifyCodeRequest $request) {
        $request->validated();

        $user = User::find($request->user_id);

        if (!$user) {
            return $this->errorResponse('User not found.', 404);
        }

        $ipAddress = request()->ip();
        $cachedCode = Cache::get($ipAddress);

        if (!$cachedCode) {
            return $this->errorResponse('Verification code has expired.', 400);
        }

        if ($cachedCode !== $request->code) {
            return $this->errorResponse('Invalid verification code.', 400);
        }
        $code1 = $this->generateCode();
        $code2 = $this->generateCode();
        $newPassword = $code1 . $code2;
        $user->update(['password' => Hash::make($newPassword)]);
        $user->save();

        Cache::forget($ipAddress);

        return $this->successResponse(['newPassword' => $newPassword], 'this is new passwoed', 200);

    }


}