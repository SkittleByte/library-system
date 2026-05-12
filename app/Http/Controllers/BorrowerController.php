<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowerRequest;
use App\Http\Requests\UpdateBorrowerRequest;
use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller
{
    public function index()
    {
        // Eager load transactions with 'Borrowed' status to optimize queries
        $borrowers = Borrower::with('transactions')->get();
        return view('borrowers.index', compact('borrowers'));
    }

    public function create()
    {
        return view('borrowers.create');
    }

    public function store(StoreBorrowerRequest $request)
    {
        Borrower::create($request->validated());

        return redirect()->route('borrowers.index')->with('success', 'Borrower added successfully.');
    }

    public function edit(Borrower $borrower)
    {
        return view('borrowers.edit', compact('borrower'));
    }

    public function update(UpdateBorrowerRequest $request, Borrower $borrower)
    {
        $borrower->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
        ]);

        return redirect()->route('borrowers.index')->with('success', 'Borrower updated successfully.');
    }

    public function destroy(Borrower $borrower)
    {
        if ($borrower->transactions()->where('status', 'Borrowed')->exists()) {
            return back()->with('error', 'Cannot delete borrower. There are active borrowed books.');
        }

        $borrower->delete();
        return redirect()->route('borrowers.index')->with('success', 'Borrower deleted successfully.');
    }
}
