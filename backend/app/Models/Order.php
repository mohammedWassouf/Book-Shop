<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $fillable = ['user_id', 'total_price', 'shipment_status', 'address', 'paying_status'];

    function borrower()
    {
        return $this->belongsTo(User::class)->where('role', 'user'); //!  change it to borrower
    }

    function books()
    {
        return $this->belongsToMany(Book::class, 'book_order')->withPivot(
        'quantity',
        'return_date',
        'status',
        'price',
        'address',
        'payment_status');
    }


}
