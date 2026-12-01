<?php

namespace App\Http\Controllers\authentication;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {

        $request->validate([

            'phone_number' => 'required | string | digits:10 | regex:/^09\d{8}$/',
            'password' => 'required | string | ',

        ], [
            'phone_number.required' => 'phone number is required',
            'phone_number.string' => 'this phone number is not valid ',
            'phone_number.digits' => 'phone number must be a 10 digits number',
            'phone_number.starts_with' => 'phone number must starts with 09',


            'password.required' => 'password field is required',
            'password.string' => 'password field must be a valid string',

        ]);


        if (!Auth::attempt($request->only('phone_number', 'password'))) {
            return response()->json(["message" => "sorry, phone number or password is wrong"], 401);
        }

        $user = User::where('phone_number', $request->phone_number)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(["message" => "WELCOME! you logged in successfully", "user" => $user, "token" => $token], 200);
    }
}
