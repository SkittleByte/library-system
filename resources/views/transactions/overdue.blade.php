@extends('layouts.app')

@section('header', 'Overdue Books')

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Borrower Name</th>
                    <th>Book Title</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->borrower->first_name }} {{ $transaction->borrower->last_name }}</td>
                    <td>{{ $transaction->book->title }}</td>
                    <td>{{ $transaction->borrow_date->format('Y-m-d') }}</td>
                    <td>{{ $transaction->due_date->format('Y-m-d') }}</td>
                    <td class="text-danger fw-bold">
                        {{ \Carbon\Carbon::parse($transaction->due_date)->diffInDays(\Carbon\Carbon::today()) }} days
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No overdue books found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
