<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\EncryptionHelper;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        // $encrypted = EncryptionHelper::encryptPassword($request->password, $request->name);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => EncryptionHelper::encryptPassword($request->password, $request->name), // simpan hasil enkripsi
        ]);

        auth()->login($user); // langsung login setelah register

        return redirect()->route('dashboard');
    }
}
