@extends('layouts.app')

@section('header', 'Borrow Book')

@section('content')
<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="borrower_id" class="form-label">Borrower</label>
                <select name="borrower_id" id="borrower_id" class="form-select" required>
                    <option value="">Select Borrower</option>
                    @foreach($borrowers as $borrower)
                        <option value="{{ $borrower->id }}" {{ old('borrower_id') == $borrower->id ? 'selected' : '' }}>
                            {{ $borrower->borrower_number }} - {{ $borrower->first_name }} {{ $borrower->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="book_id" class="form-label">Book</label>
                <select name="book_id" id="book_id" class="form-select" required>
                    <option value="">Select Book</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->isbn }} - {{ $book->title }} ({{ $book->available_copies }} available)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="borrow_date" class="form-label">Borrow Date</label>
                <input type="date" name="borrow_date" id="borrow_date" class="form-control" value="{{ old('borrow_date', \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Submit Borrow</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
