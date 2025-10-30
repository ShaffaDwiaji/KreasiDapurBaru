<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Helpers\EncryptionHelper;

class AuthController extends Controller{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found']);
        }

        $encrypted = EncryptionHelper::encryptPassword($request->password, $user->name);

        if ($encrypted !== $user->password) {
            return back()->withErrors(['password' => 'Invalid credentials']);
        }

        Auth::login($user);

        return redirect()->route('dashboard'); 
    }
    // BB Modif

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
