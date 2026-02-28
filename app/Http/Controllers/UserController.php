<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistreUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function registre(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|string|max:255|unique:users,email',
            'password' => 'required|min:8|string|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|string',
            'password' => 'required|string'
        ]);
        if (!Auth::attempt($request->only('email','password'))) {
           return response()->json([ 'message' => 'Invalid credentials' ], 401); 
        }
        $user = User::where('email' , $request->email)->firstOrFail();

        $token = $user->createToken('auth_token')->plainTextToken;
        
        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Logged out successfully'
        ], 200);
    }



    public function showProfile($id)
    {
        $user = User::findOrfail($id);
        $profile = $user->profile;
        return response()->json([
            'message' => 'Profile retrieved successfully',
            'data' => $profile
        ], 200);
    }

    public function showTasks($id)
    {
        $user = User::findOrfail($id);
        $tasks = $user->tasks;
        return response()->json([
            'message' => 'Tasks retrieved successfully',
            'data' => $tasks
        ], 200);
    }

}
