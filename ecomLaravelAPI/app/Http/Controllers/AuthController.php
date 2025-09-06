<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use App\Mail\OtpMail;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Support\Facades\DB;


class AuthController extends Controller
{
    
    public function showLogin()
    {
        return view('auth.userlogin');
    }

    public function userLogin(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->save();

        Mail::to($user->email)->send(new OtpMail($user, $otp));

        Auth::logout();

        $request->session()->put('otp_user_id', $user->id);

        return redirect()->route('userlogin')->with('success', 'OTP sent to your email.');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
}

public function showOtpForm()
{
    return view('auth.verify_otp');
}

public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|digits:6',
    ]);

    $userId = $request->session()->get('otp_user_id');
    $user = User::find($userId);

    if ($user && $user->otp == $request->otp) {
        $user->is_verified = 1;
        $user->otp = null;
        $user->save();

        Auth::login($user);
        $request->session()->forget('otp_user_id');
        return redirect('/user.midwelcomepage');
    }

    return back()->withErrors(['otp' => 'Invalid OTP.']);
}

    public function showadmin()
    {
        return view('auth.adminlogin');
    }

    public function adminlogin(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    } else {
        Auth::logout();
        return back()->with('error', 'Access denied. Not an admin account.');
    }
}
return back()->with('error', 'Invalid credentials.');
}

    public function admindashboard()
{
    if (Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized action.');
    }

    $totalProducts = \App\Models\CartItem::count();
    $totalOrders = \App\Models\Order::count();

    $revenueTotal = \App\Models\Order::select(DB::raw('SUM(product_price * quantity) as total'))
                         ->value('total') ?? 0;

    return view('admin.dashboard', compact(
        'totalProducts',
        'totalOrders',
        'revenueTotal'
    ));
}


    public function showRegister()
    {
        return view('auth.register');
    }

    
public function register(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'email'      => 'required|email|unique:users',
        'password'   => 'required|string|min:6|confirmed',
    ]);

    $plainPassword = $validated['password']; 

    $user = User::create([
        'first_name' => $validated['first_name'],
        'last_name'  => $validated['last_name'],
        'email'      => $validated['email'],
        'password'   => Hash::make($plainPassword),
        'role'       => 'user',
        'is_verified'=> 0,
    ]);

    Mail::to($user->email)->send(new WelcomeMail($user, $plainPassword));

    Auth::login($user);

    return redirect()->route('register')->with('success', "Welcome {$user->first_name}, you have successfully registered!");
}



public function logout(Request $request)
{
    $request->session()->forget('cart');

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/userlogin');
}


public function adminViewOrders()
{
    $orders = \App\Models\Order::orderBy('created_at', 'desc')->get();
    return view('admin.view_orders', compact('orders'));
}


}
