<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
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
        return response()->json(Order::with(['borrower', 'books'])->get(), 200);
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
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'return_date' => ['required', 'date', 'after:today']
        ]);

        $book_ids = collect($validated['books'])->pluck('id')->toArray();     //* updating logic here in order to send only one query :)
        $database_books = Book::query()->whereIn('id', $book_ids)->get()->keyBy('id');

        foreach ($validated['books'] as $book) {
            if ($book['quantity'] > $database_books[$book['id']]->available) {
                return response()->json(["message" => "quantities are more than what in the database"], 422);
            }
        }

        $order = DB::transaction(function () use ($validated, $database_books) {
            $total = 0;
            $user = Auth::user()->load('profile');
            $order = Order::create([
                'user_id' => Auth::user()->id,
                'total_price' => 0,
                'shipment_status' => 'preparing',
                'address' => $validated['address'],
                'paying_status' => 'unpaid',
                'return_date'     => $validated['return_date'],
            ]);
            foreach ($validated['books'] as $book) {
                $order->books()->attach([
                    $book['id'] => [
                        'quantity' => $book['quantity'],
                    ],
                ]);

                $total += $database_books[$book['id']]->price * $book['quantity'];
            }
            $order->update(['total_price' => $total]);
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
        if ($order->paying_status === 'unpaid') {
            return response()->json(["message" => "user must pay first"], 200);
        }



        $validated = $request->validate([
            'shipment_status' => 'required|in:preparing,sent,recieved,returned',
        ]);



        if ($order->shipment_status === $validated['shipment_status']) {
            return response()->json(["message" => "already proceeded"], 200);
        }


        try {
            DB::transaction(function () use ($order, $validated) {
                if ($order->shipment_status !== 'sent' && $validated['shipment_status'] === 'sent') {
                    foreach ($order->books as $book) {
                       
                        if ($book->available < $book->pivot->quantity) {
                            throw new \RuntimeException("not enough stock available for book: {$book->title}");
                        }

                        $book->decrement('available', $book->pivot->quantity);
                    }
                }

                if ($order->shipment_status === 'sent' && $validated['shipment_status'] === 'returned') {
                    foreach ($order->books as $book) {
                        $book->increment('available', $book->pivot->quantity);
                    }
                }

                $order->update($validated);
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        return response()->json(['message' => 'Status Updated Successfully', 'order' => $order]);
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        if ($order->paying_status === 'paid') {
            return response()->json(["message" => "already paid"], 200);
        }
        $user_id = $order->user_id;
        $user = User::where('id', $user_id)->first();
        $validated = $request->validate([
            'paying_status' => 'required|in:paid',
        ]);

        if ($validated['paying_status'] === 'paid') {
            if ($user->balance >= $order->total_price)
                $user->decrement('balance', $order->total_price);
            else return response()->json(["insufficient funds"], 400);
        }
        $order->update($validated);
        return response()->json(['message' => 'Payment Status Updated Successfully', 'order' => $order]);
    }
}
