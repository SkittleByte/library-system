<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'genre',
        'isbn',
        'total_copies',
        'available_copies',
    ];

    // Eloquent relationship: A book has many transactions.
    // This allows us to access the history of borrowers via $book->transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
