<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
///////////////////////////
  // make sure your controller handles author creation
///////////////////////////
//books must run after authors. ensure your timestamped filenames reflect that.
///////////////////////////

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all()->load(['author', 'categories']);
        return response()->json(["message" => "here are all the books", "books" => $books], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)             // add logic : adding the same book with the same auther adds the quantities together
    {
        $user_role = Auth::user()->role;

        if (!($user_role === "admin" || $user_role === "main_admin")) {
            return response()->json(["you are not admin"], 403);
        }


        $validated = $request->validate(
            [
                'title' => 'required | string | max:255 |unique:books,title',
                'quantity' => 'nullable | integer |min:1 |max:999',
                'price' => 'required | numeric | decimal:0,2 | min:0 |max:999.0',

                'rating' => 'required | numeric | decimal:0,1 | min:0 |max:10.0',
                'publish_date' => 'required | date | before:today ',
                'cover' => 'sometimes | image | mimes:png,jpg,jpeg,gif | max:3096',

                'description' => 'nullable | string | max:1000',
                'author' => 'required | string',
                'category_ids' => 'required|array|min:1',
                'category_ids.*' => 'exists:categories,id'

            ],
            [

                'title.required' => 'title field is required',
                'title.string' => 'title must be a valid string',
                'title.max' => 'title is too large',


                'quantity.integer' => 'quantity must be a valid integer',
                'quantity.min' => 'quantity field cannot be less than one character',
                'quantity.max' => 'quantity field cannot be more than 999 characters',

                'price.required' => 'price field is required',
                'price.numeric' => 'price must be a valid number',
                'price.decimal' => 'price must be something like 99.99', //            change it later
                'price.min' => 'price cannot be less than 0',

                'description.string' => 'description must be a valid string',
                'description.max' => 'description is too large',

                'author.required' => 'author field is required',
                'author.string' => 'author must be a valid string',

                'rating.required' => 'rating field is required',
                'rating.numeric' => 'rating must be a valid number',
                'rating.decimal' => 'rating must be something like 6.5', //            change it later
                'rating.min' => 'rating cannot be less than 0',
                'rating.max' => 'rating cannot be more than 10',

                'publish_date.required' => 'publish date field is required',
                'publish_date.date' => 'rating field must be a valid date',
                'publish_date.before' => 'rating field must be a valid date before today',

                'cover.max' => 'max size is 3 MB'
            ]
        );

        $path = $request->file('cover')
            ->store('books_covers', 'public');
        $author = Author::where('name', $request->author)->first();

        if (!($author === null)) {                                  // here code the adding logic

            $author_id = $author->id;
            $book = Book::create(
                [

                    'author_id' => $author_id,
                    'title' => $validated['title'],
                    'quantity' => $validated['quantity'] ?? 0,
                    'price' => $validated['price'],
                    'description' => $request->description,
                    'rating' => $validated['rating'],
                    'cover' => $path ?? null,
                    'available' => $validated['quantity'] ?? 0


                ]
            );
            $book->categories()->attach($validated['category_ids']);
            return response()->json(["message" => "book added successfully", "book" => $book->load(['author', 'categories'])], 201);
        }


        //creating the author if it doesn't exist

        $new_made_author = Author::create([
            'name' => $request->author
        ]);

        $new_author_id = $new_made_author->id;

        $book_2 = Book::create([

            'author_id' => $new_author_id,
            'title' => $validated['title'],
            'quantity' => $validated['quantity'] ?? 0,
            'price' => $validated['price'],
            'description' => $request->description,
            'rating' => $validated['rating'],
            'cover' =>  $path ?? null,
            'available' => $validated['quantity'] ?? 0

        ]);
        $book_2->categories()->attach($validated['category_ids']);
            return response()->json(["message" => "book added successfully", "book" => $book_2->load(['author', 'categories'])], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return response()->json($book->load(['author', 'categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }


    ///////////////////

    function search(Request $request)
    {

        $validated = $request->validate([
            'search_item' => ['required', 'string', 'max:255']
        ]);


        $search_item = $validated['search_item'];



        $books = Book::where(function ($query) use ($search_item) {

            $query->where('title', 'like', "%{$search_item}%")
                ->orWhereHas('author', function ($aot_query) use ($search_item) {
                    $aot_query->where('name', 'like', "%{$search_item}%");
                })
                ->orWhereHas('categories', function ($cat_query) use ($search_item) {
                    $cat_query->where('name', 'like', "%{$search_item}%");
                });
        })->get();

        if ($books->isNotEmpty()) {
            $books2=$books->load(['author', 'categories']);
            return response()->json($books2, 200);
        }

        return response()->json(["message" => "did not found any books"], 404);
    }

    function toggleFavorite(Book $book)
    {

        $user = User::findOrFail(Auth::id());

        if ($user->favoriteBooks()->where('book_id', $book->id)->exists()) {
            $user->favoriteBooks()->detach($book->id);

            return response()->json(['message' => 'Removed from favorites']);
        }

        $user->favoriteBooks()->attach($book->id);

        return response()->json(['message' => 'Added to favorites']);
    }
    public function getFavorites()
    {
        $user = User::findOrFail(Auth::id());

        return response()->json($user->favoriteBooks()->get());
    }
}
