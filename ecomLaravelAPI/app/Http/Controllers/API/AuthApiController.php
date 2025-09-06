<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use App\Mail\OtpMail;




class AuthApiController extends Controller
{

public function userlogin(Request $request)
{
    try {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid email or password.',
            ], 401);
        }

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->save();

        Mail::to($user->email)->send(new OtpMail($user, $otp));

        return response()->json([
            'status'  => 'otp_required',
            'message' => 'OTP sent to your email.',
            'user_id' => $user->id,
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => 'validation_error',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Login failed.',
            'error'   => $e->getMessage(),
        ], 500);
    }
}


public function verifyOtp(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'otp'     => 'required|digits:6',
    ]);

    $user = User::find($request->user_id);

    if ($user && $user->otp == $request->otp) {
        $user->is_verified = 1;
        $user->otp = null;
        $user->save();

        $token = $user->createToken('MyShop')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'OTP verified. Login successful.',
            'token'   => $token,
            'user'    => [
                'id'         => $user->id,
                'first_name' => $user->first_name,
                'last_name'  => $user->last_name,
                'email'      => $user->email,
                'role'       => $user->role,
            ]
        ]);
    }

    return response()->json([
        'status'  => 'error',
        'message' => 'Invalid OTP.',
    ], 403);
}




public function register(Request $request)
{
    try {
        $validated = $request->validate([
            'first_name'            => 'required|string|max:255',
            'last_name'             => 'required|string|max:255',
            'email'                 => 'required|email|unique:users',
            'password'              => 'required|string|min:6|confirmed'  // must send password_confirmation too
        ]);

        $plainPassword = $validated['password'];

        $user = User::create([
            'first_name'  => $validated['first_name'],
            'last_name'   => $validated['last_name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($plainPassword),
            'role'        => 'user',
            'is_verified' => 0,
        ]);

        Mail::to($user->email)->send(new WelcomeMail($user, $plainPassword));

        $token = $user->createToken('MyShop')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => "Welcome {$user->first_name}, you have successfully registered!",
            'token'   => $token,
            'user'    => [
                'id'         => $user->id,
                'first_name' => $user->first_name,
                'last_name'  => $user->last_name,
                'email'      => $user->email,
                'role'       => $user->role,
            ]
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors'  => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong during registration.',
            'error'   => $e->getMessage()
        ], 500);
    }
}

public function logout(Request $request)
{
    try {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful. Token revoked.'
        ], 200);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Logout failed.',
            'error'   => $e->getMessage()
        ], 500);
    }
}


}

