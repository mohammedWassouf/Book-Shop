<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    function showOrderDetails(Request $request)
    {
        $user_id = $request->user()->id;
        //  $orders = $request->user()->orders()->with('books')->get();
        //  $details = [];

        $data = DB::table('orders AS o')->where('user_id', $user_id)->join('book_order AS bo', 'o.id', 'bo.order_id')->join('books AS b', 'bo.book_id', 'b.id')->select('o.id AS order_id', 'b.title', 'bo.quantity', 'o.return_date', 'o.shipment_status', 'o.paying_status', 'o.total_price')->get()->groupBy(['order_id','return_date']);
        //dump($data);
        // foreach ($orders as $order) {   //! THIS IS BAD WAY OF GETTING THE INFO ,, CHANGE IT LATER (it works for now)
        //     foreach ($order->books as $book) {
        //         $details[] = [$book->title, $book->pivot->return_date, $book->pivot->shipment_status];  //! add the rest of the details
        //     }
        // }


        return response()->json($data, 200);
    }


    function get_wallet_cash()
    {
        return response()->json(['balance' => Auth::user()->balance]);
    }
}
