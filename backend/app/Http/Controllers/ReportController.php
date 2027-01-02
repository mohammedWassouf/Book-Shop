<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
   public function ordersReport(Request $request)
{
    $validated = $request->validate([
        'from' => 'required|date',
        'to' => 'required|date|after_or_equal:from',
    ]);

    $orders = Order::with(['borrower', 'books'])
        ->whereDate('created_at', '>=', $validated['from'])
        ->whereDate('created_at', '<=', $validated['to'])
        ->get();

    return response()->json([
        'from' => $validated['from'],
        'to' => $validated['to'],
        'total_orders' => $orders->count(),

        'orders' => $orders->map(function ($order) {
            return [
                'order_id' => $order->id,
                'borrower' => [
                    'id' => $order->borrower?->id,
                    'name' => $order->borrower?->name,
                    'phone_number' => $order->borrower?->phone_number,
                ],
                'total_price' => $order->total_price,
                'shipment_status' => $order->shipment_status,
                'paying_status' => $order->paying_status,
                'return_date' => $order->return_date,

                'books' => $order->books->map(function ($book) {
                    return [
                        'id' => $book->id,
                        'title' => $book->title,
                        'quantity' => $book->pivot->quantity,
                        'price' => $book->price,
                    ];
                })
            ];
        })
    ]);
}

    public function borrowedBooksReport(Request $request)
{
    $validated = $request->validate([
        'from' => 'required|date',
        'to' => 'required|date|after_or_equal:from',
    ]);

    $books = DB::table('book_order')
        ->join('orders', 'book_order.order_id', '=', 'orders.id')
        ->join('books', 'book_order.book_id', '=', 'books.id')
        ->whereDate('orders.created_at', '>=', $validated['from'])
        ->whereDate('orders.created_at', '<=', $validated['to'])
        ->whereIn('orders.shipment_status', ['sent', 'recieved', 'returned'])
        ->select('books.id', 'books.title')
        ->selectRaw('COUNT(DISTINCT book_order.order_id) as orders_count')
        ->selectRaw('SUM(book_order.quantity) as borrowed_quantity')
        ->groupBy('books.id', 'books.title')
        ->orderByDesc('borrowed_quantity')
        ->get();

    return response()->json([
        'from' => $validated['from'],
        'to' => $validated['to'],
        'total_books' => $books->sum('borrowed_quantity'),
        'books' => $books
    ]);
}
}