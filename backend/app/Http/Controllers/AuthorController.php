<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::all();
        return response()->json(["message" => "here are the authors", "authors" => $authors], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required | string |unique:authors,name',

        ], [
            'name.required' => 'author name is required',
            'name.unique' => 'author name already exists'

        ]);


        $author = Author::create([
            'name' => $request->name
        ]);

        return response()->json(["message" => "author is added", "author" => $author], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {

        $request->validate([
            'name' => 'required | string ',

        ], [
            'name.required' => 'author name is required',
        ]);

        $author = Author::where('name', $request->name)->firstOrFail();
        if (!$author === null)
            return response()->json(["message" => "here is the aothor", "author" => $author], 200);

        return response()->json(["message" => "sorry there is no author with this name"], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $old, Author $new)
    // {

    //     $old->validate([
    //         'name' => 'required | string ',

    //     ], [
    //         'name.required' => 'author name is required',
    //     ]);



    //     $new->validate([
    //         'name' => 'required | string |unique:authors,name',

    //     ], [
    //         'name.required' => 'author name is required',
    //         'name.unique' => 'author name already exists'

    //     ]);
    //     $old = Author::where('name', $old->name)->firstOrFail();

    //     $new = Author::update([
    //         'name' => $new->name
    //     ]);

    //     return  response()->json(["message" => "author data updated succefully", "author" => $author], 200);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {

        $request->validate([
            'name' => 'required | string ',

        ], [
            'name.required' => 'author name is required',
        ]);

        $author = Author::where('name', $request->name)->firstOrFail()->delete();
        return  response()->json(["message" => "author has been deleted succefully"], 200);
    }


//BOOKS RELATED FUN'S   





}
