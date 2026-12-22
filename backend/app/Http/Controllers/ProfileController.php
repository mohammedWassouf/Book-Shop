<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profiles = Profile::all();
        return response()->json(["message" => "here are the profiles", "profiles" => $profiles], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'address' => 'required | string | in:Hama,Damascus',
                'date_of_birth' => 'required|date',
                'avatar' => 'sometimes | image | mimes:png,jpg,jpeg,gif | max:3096'
            ],
            [
                'avatar.max' => 'max size is 3 MB'
            ]
        );

        $user_id = Auth::user()->id;
        $validated['user_id'] = $user_id;
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;

            $profile = Profile::create($validated);
            return response()->json(["message" => "profile has been created successfully !!", "profile" => $profile], 201);
        }
        $profile = Profile::create($validated);
            return response()->json(["message" => "profile has been created successfully !!", "profile" => $profile], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $profile = Auth::user()->profile;
        return response()->json(["user data" => Auth::user()], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $profile = Auth::user()->profile;

        $validated = $request->validate(
            [
                'address' => 'sometimes | string | in:Hama,Damascus',
                'date_of_birth' => 'sometimes|date',
                'avatar' => 'sometimes | image | mimes:png,jpg,jpeg,gif | max:3096'
            ],
            [
                'avatar.max' => 'max size is 3 MB'
            ]
        );


        $profile->update($validated);
        return  response()->json(["message" => "profile data updated succefully", "profile" => $profile], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $profile = Auth::user()->profile->delete();
        return  response()->json(["message" => "profile has been deleted succefully"], 200);
    }



    function checkRole(Request $request)
    {
        $user_role = Auth::user()->role;
        return response()->json(["role" => $user_role], 200);
    }
}
