<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function userAuthStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'response' => 'User Creation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $data = $validator->validated();

        try {
            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->is_active = true;
            $user->save();

            return response()->json([
                'status' => true,
                'response' => 'User Created Successfully'
            ],201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'response' => 'User Creation Failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
