<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller
{
    public function index()
    {
        $borrowers = Borrower::all();
        return view('borrowers.index', compact('borrowers'));
    }

    public function create()
    {
        return view('borrowers.create');
    }

    public function store(Request $request)
    {
        // Validation rules:
        // borrower_number must be unique in the borrowers table.
        // email must be a valid email string and unique.
        // contact_number is constrained to exactly 11 numeric digits.
        $request->validate([
            'borrower_number' => 'required|string|max:255|unique:borrowers',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:borrowers',
            'contact_number' => 'required|numeric|digits:11',
        ]);

        Borrower::create($request->all());

        return redirect()->route('borrowers.index')->with('success', 'Borrower added successfully.');
    }

    public function edit(Borrower $borrower)
    {
        return view('borrowers.edit', compact('borrower'));
    }

    public function update(Request $request, Borrower $borrower)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:borrowers,email,' . $borrower->id,
            'contact_number' => 'required|numeric|digits:11',
        ]);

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
