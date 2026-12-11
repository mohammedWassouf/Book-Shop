<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $borrower_id = Auth::user()->id;
        $validated = $request->validate([
            'books' => ['required', 'array', 'min:1'],
            'books.*.id' => ['required', 'integer', 'distinct', 'exists:books,id'],
            'books.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'books.*.return_date' => ['required', 'date', 'after:today'], //!  address
        ]);

        $book_ids = collect($validated['books'])->pluck('id')->toArray();     //* updating logic here in order to send only one query :)
        $database_books = Book::query()->whereIn('id', $book_ids)->get()->keyBy('id');

        foreach ($validated['books'] as $book) {
            if ($book['quantity'] > $database_books[$book['id']]->quantity) {
                return response()->json(["message" => "quantities are more than what in the database"], 422);
            }
        }

        $order = DB::transaction(function () use ($validated) {

            $order = Order::create([
                'user_id' => Auth::user()->id,
                'price' => 0,
                'shipment_status' => 'preparing',
                'address' => 'non',
                'paying_status' => 'unpaid'
            ]);
            foreach ($validated['books'] as $book) {
                $order->books()->attach([$book['id'] => [
                    'quantity' => $book['quantity'],
                    'return_date' => $book['return_date'],
                ]]);

                $database_book = Book::where('id', $book['id'])->first();
                $database_book->decrement('quantity', $book['quantity']);
            }

            return $order;
        });


        return response()->json(["message" => "order created succefully", "borrower" => $borrower_id, "details" => $order], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
