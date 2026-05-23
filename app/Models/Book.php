<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Borrowing;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'status',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
