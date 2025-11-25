<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class OtpController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        if ($request->otp != session('otp')) {
            return back()->with('error', 'Invalid OTP. Please try again.');
        }

        $data = session('pending_user');

        // Create user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'image' => $data['image'],
        ]);

        Auth::login($user);

        session()->forget(['pending_user', 'otp']);

        return redirect()->route('home');
    }
}
