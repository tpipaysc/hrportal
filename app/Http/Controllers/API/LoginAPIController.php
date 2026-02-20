<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Exception;

class LoginAPIController extends Controller
{
   public function login(Request $request)
{
    try {
        // ✅ Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // ✅ Attempt login
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = Auth::user();

        // 🚫 Allow ONLY staff
        if ($user->role !== 'staff') {
            Auth::logout(); // logout immediately

            return response()->json([
                'status' => false,
                'message' => 'Access denied. Staff only.',
            ], 403);
        }

        // ✅ Create token
        $token = $user->createToken('staff-api-token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            // 'error' => $e->getMessage(), // hide in production
        ], 500);
    }
}

}
