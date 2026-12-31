<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;


class AuthController extends Controller
{
    public function register(Request $request){
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8),
                ],
            ]);

        //Create User

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        //Generate API Token
        $token = $user->createToken('auth_token')->plainTextToken;


        return response()->json([
            'success' => true,
            'message' => 'User Registered successfully',
            'user' => $user,
            'token' => $token,
        ], 201);

    }

//Hash::make()	Password hash karta hai
//createToken()	Sanctum token generate karta hai
//plainTextToken	API response mein usable token deta hai


public function login(Request $request){
    //validate input
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string'
    ]);

    //Find user by email
    $user = User::Where('email', $validated['email'])->first();

    //verify credentials
    if(!$user ||  !Hash::Check($validated['password'], $user->password)){
        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password'
        ], 401);
    }
//Hash::check() password ko verify karta hai.
//Password database se plain text mein compare nahi hota. Laravel secure hash verification karta hai.

        // Generate API token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ]);
}


// Get logged-in user profile
public function profile(Request $request){
    return response()->json([
        'success' => true,
        'message' => 'Profile fetched successfully',
        'user' => $request->user(),
    ]);
}


// Logout user
public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'success' => true,
        'message' => 'Logout successful',
    ]);
}
//currentAccessToken()->delete() sirf current login token revoke karta hai.
//Authentication tells us who you are, while Authorization decides what you are allowed to do.
}
