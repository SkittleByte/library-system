<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrower extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_number',
        'first_name',
        'last_name',
        'email',
        'contact_number',
    ];

    // Eloquent relationship: A borrower has many transactions.
    // This allows us to track all books borrowed by a specific person via $borrower->transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
