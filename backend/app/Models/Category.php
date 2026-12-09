<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

protected $guarded = ['id'];

protected $fillable = ['name'];

    function books()  {
        return $this->belongsToMany(Book::class,'book_category');
    }
}
