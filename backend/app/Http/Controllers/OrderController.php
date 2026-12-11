<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psy\Completion\FuzzyMatcher;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {  
return Order::with([
        'borrower',
        'books'
    ])->get();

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

        foreach ($validated['books'] as $book) {
            $database_book = Book::find($book['id']);
            //dd($database_book);
            if ($book['quantity'] > $database_book->quantity) {
                return response()->json(["message" => "quantities are more than what in the database"], 422);
            }
        }




        $order = DB::transaction(function () use ($validated) {

            $order = Order::create([
                'user_id' => Auth::user()->id
            ]);
            foreach ($validated['books'] as $book) {
                $order->books()->attach([$book['id'] => [
                    'quantity' => $book['quantity'],
                    'return_date' => $book['return_date'],
                    'price' => 0,
                    'status' => 'preparing',
                    'address' => 'non'
                ]]);

                $database_book = Book::where('id', $book['id'])->first();
                //$database_book->decrement('quantity', $book['quantity']);  //! decrement when status becomes sent ????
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
 
    public function updateShipmentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'shipment_status' => 'required|in:preparing,sent,received',
        ]);
        if ($order->shipment_status !== 'sent'&&$validated['shipment_status'] === 'sent')  // Status = Sent ==> Decrement from DataBase
            {
                foreach ($order->books as $book)
                    {
                        $book->decrement('quantity',$book->pivot->quantity);
                    }
            }
        if ($order->shipment_status === 'sent'&&$validated['shipment_status'] === 'received') // Status = received ==> increment in DataBase
            {
                foreach ($order->books as $book)
                    {
                        $book->increment('quantity',$book->pivot->quantity);
                    }
            }
        $order->update($validated);

        return response()->json(['message' => 'Status Updated Successfully']);
        }
    public function updatePaymentStatus(Request $request,Order $order,Book $book){
        
        $validated = $request->validate(['payment_status' => 'required|in:paid,unpaid']);

        $order->books()->updateExistingPivot($book->id,['payment_status' => $validated['payment_status']]);

        return response()->json(['message' => 'Payment Status Updated Successfully']);

    }
}
