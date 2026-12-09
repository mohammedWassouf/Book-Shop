<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $guarded = ['id'];

    function books()
    {
        return $this->hasMany(Book::class);
    }
    protected $hidden = [
    'created_at',
    'updated_at',
    'id'
];
}
