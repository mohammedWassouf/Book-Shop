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

    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'quantity' => 'nullable|integer|min:1|max:999',
            'price' => 'required|numeric|decimal:0,2|min:0|max:999',
            'rating' => 'required|numeric|decimal:0,1|min:0|max:10',
            'publish_date' => 'required|date|before:today',
            'cover' => 'sometimes|image|mimes:png,jpg,jpeg,gif|max:3096',
            'description' => 'nullable|string|max:1000',
            'author' => 'required|string',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id'
        ]);

        $quantity = $validated['quantity'] ?? 0;

        //* find author or create a new one
        $author = Author::firstOrCreate([
            'name' => trim($validated['author'])
        ]);


        $book = Book::where('title', trim($validated['title']))->where('author_id', $author->id)->first();

        //! book  exists
        if ($book !== null) {

            $book->increment('quantity', $quantity);
            $book->increment('available', $quantity);

            $book->categories()->syncWithoutDetaching(
                $validated['category_ids']
            );

            return response()->json([
                'message' => 'book already exists. quantity updated successfully.',
                'book' => $book->fresh()->load(['author', 'categories'])
            ], 200);
        }

        //! book does not exist .. create a new one

        $path = null;

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')
                ->store('books_covers', 'public');
        }

        $book = Book::create([
            'author_id' => $author->id,
            'title' => trim($validated['title']),
            'quantity' => $quantity,
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'rating' => $validated['rating'],
            'cover' => $path,
            'available' => $quantity
        ]);

        $book->categories()->attach($validated['category_ids']);

        return response()->json([
            'message' => 'book added successfully',
            'book' => $book->load(['author', 'categories'])
        ], 201);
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
    $validated = $request->validate([
        'title' => 'sometimes|required|string|max:255',
        'quantity' => 'sometimes|required|integer|min:0|max:999',
        'price' => 'sometimes|required|numeric|decimal:0,2|min:0|max:999',
        'rating' => 'sometimes|required|numeric|decimal:0,1|min:0|max:10',
        'publish_date' => 'sometimes|required|date|before:today',
        'cover' => 'sometimes|image|mimes:png,jpg,jpeg,gif|max:3096',
        'description' => 'sometimes|nullable|string|max:1000',
        'category_ids' => 'sometimes|required|array|min:1',
        'category_ids.*' => 'integer|distinct|exists:categories,id',
        'author' => 'prohibited',
        'author_id' => 'prohibited'
    ]);

    // للتاكد من عدم انقاص الكمية في حال وجود استعارة 
    if (array_key_exists('quantity', $validated)) {
        $difference = $validated['quantity'] - $book->quantity;

        if ($book->available + $difference < 0) {
            return response()->json([
                'message' => 'Cannot reduce quantity below borrowed copies'
            ], 422);
        }

        $book->available += $difference;
        $book->quantity = $validated['quantity'];
    }


    foreach (['title','price','rating','publish_date','description'] as $field) {
        if (array_key_exists($field, $validated)) {
            $book->$field = $validated[$field];
        }
    }

    // Update cover if provided
    if ($request->hasFile('cover')) {
        $book->cover = $request->file('cover')->store('books_covers', 'public');
    }

    $book->save();

    // Update categories only if provided
    if (array_key_exists('category_ids', $validated)) {
        $book->categories()->sync($validated['category_ids']);
    }

    return response()->json([
        'message' => 'Book updated successfully',
        'book' => $book->fresh()->load(['author', 'categories'])
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
{
    if ($book->orders()->exists()) {
        return response()->json([
            'message' => 'Cannot delete book because it has order records'], 409);
    }

    $book->delete();

    return response()->json(['message' => 'Book deleted successfully'], 200);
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
            $books2 = $books->load(['author', 'categories']);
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
