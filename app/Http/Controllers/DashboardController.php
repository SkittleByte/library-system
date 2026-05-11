<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::sum('total_copies');
        $availableBooks = Book::sum('available_copies');
        $borrowedBooks = Transaction::where('status', 'Borrowed')->count();
        
        $overdueBooks = Transaction::where('status', 'Borrowed')
            ->where('due_date', '<', Carbon::today())
            ->count();
            
        $totalBorrowers = Borrower::count();

        return view('dashboard', compact(
            'totalBooks', 
            'availableBooks', 
            'borrowedBooks', 
            'overdueBooks', 
            'totalBorrowers'
        ));
    }
}
