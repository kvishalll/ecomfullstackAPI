<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminAuthApiController extends Controller
{
    public function adminlogin(Request $request)
{
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    $user = User::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password.',
        ], 401);
    }

    if ($user->role !== 'admin') {
        return response()->json([
            'success' => false,
            'message' => 'Access denied. Not an admin account.',
        ], 403);
    }

    $token = $user->createToken('AdminAppToken')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Admin login successful.',
        'token'   => $token,
        'user'    => [
            'id'    => $user->id,
            'email' => $user->email,
            'role'  => $user->role,
        ]
    ], 200);
}

}

