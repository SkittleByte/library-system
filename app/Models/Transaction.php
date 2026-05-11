<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    // Eloquent relationship: A transaction belongs to a specific book.
    // This allows us to access the book details via $transaction->book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Eloquent relationship: A transaction belongs to a specific borrower.
    // This allows us to access the borrower details via $transaction->borrower
    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }
}
