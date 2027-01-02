<?php

namespace App\Http\Controllers\authentication;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {

        $request->validate([

            'name' => 'required | string | min:3 | max:20 ',
            'phone_number' => 'required | string | digits:10 | regex:/^09\d{8}$/ |unique:users,phone_number',
            'password' => 'required | string | min:8 | max:20 | confirmed ',
            'role' => 'nullable | string | in:admin,user'

        ], [

            'name.required' => 'name field is required',
            'name.string' => 'name field must be a valid string',
            'name.min' => 'name field must be atleast three characters',
            'name.max' => 'name field can not be more than 20 characters ',

            'phone_number.required' => 'phone number is required',
            'phone_number.string' => 'this phone number is not valid ',
            'phone_number.digits' => 'phone number must be a 10 digits number',
            'phone_number.unique' => 'cannot use the same phone number more than once',
            'phone_number.starts_with' => 'phone number must starts with 09',

            'password.required' => 'password field is required',
            'password.string' => 'password field must be a valid string',
            'password.min' => 'password field must be atleast 8 characters',
            'password.max' => 'password field can not be more than 20 characters ',

            'role.string' => 'role must be either (user) or (admin)',
            'role.in' => 'role must be either (user) or (admin)',
        ]);


        $user =  User::create([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'role' => $request->role ?? 'user',
            'password' => $request->password,
        ]);

        return response()->json(["message" => "WELCOME ! ,account created succefully ", "user" => $user], 201);
    }


    public function createAdmin(Request $request)  {
        if ($request->user()?->role !== 'main_admin') {
            return response()->json(['message' => 'Only main admin can create admins'], 403);}

        
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:20',
            'phone_number' => ['required','string','digits:10','regex:/^09\d{8}$/','unique:users,phone_number'],
            'password' => 'required|string|min:8|max:20|confirmed'
            ]);

        $admin = User::create([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'password' => $validated['password'],
            'role' => 'admin'
            ]);
            
    return response()->json(['message' => 'Admin created successfully','admin' => $admin], 201);
    }
}
