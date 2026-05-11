<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['book', 'borrower'])->orderBy('id', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $books = Book::where('available_copies', '>', 0)->get();
        $borrowers = Borrower::all();
        return view('transactions.create', compact('books', 'borrowers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_id' => 'required|exists:borrowers,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_copies <= 0) {
            return back()->with('error', 'Book is not available.');
        }

        $existing = Transaction::where('borrower_id', $request->borrower_id)
            ->where('book_id', $request->book_id)
            ->where('status', 'Borrowed')
            ->first();

        if ($existing) {
            return back()->with('error', 'Borrower already has an active borrow for this book.');
        }

        // Compute the due date by parsing the requested borrow date using Carbon,
        // and adding exactly 7 days to it.
        $dueDate = Carbon::parse($request->borrow_date)->addDays(7);

        Transaction::create([
            'borrower_id' => $request->borrower_id,
            'book_id' => $request->book_id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $dueDate,
            'status' => 'Borrowed',
        ]);

        $book->decrement('available_copies');

        return redirect()->route('transactions.index')->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Transaction $transaction)
    {
        if ($transaction->status !== 'Borrowed') {
            return back()->with('error', 'Book is already returned or invalid status.');
        }

        $transaction->update([
            'status' => 'Returned',
            'return_date' => Carbon::now(),
        ]);

        $transaction->book->increment('available_copies');

        return redirect()->route('transactions.index')->with('success', 'Book returned successfully.');
    }

    public function overdue()
    {
        // Overdue logic using Carbon:
        // Find all active 'Borrowed' transactions where the due_date is strictly less than Carbon::today() (today's date at 00:00:00).
        $transactions = Transaction::with(['book', 'borrower'])
            ->where('status', 'Borrowed')
            ->where('due_date', '<', Carbon::today())
            ->get();

        return view('transactions.overdue', compact('transactions'));
    }
}
