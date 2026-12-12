<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }


    function author()
    {
        return $this->belongsTo(Author::class);
    }

    function orders()
    {
        return $this->belongsToMany(Order::class, 'book_order')->withPivot('quantity', 'return_date');
    }
    protected $hidden = [
        'created_at',
        'updated_at',
        'author_id',
        'pivot'
    ];
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorite_books');
    }
}
