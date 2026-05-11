@extends('layouts.app')

@section('header', 'Transactions')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Transaction History</h5>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Borrow Book</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Borrower</th>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>{{ $transaction->borrower->first_name }} {{ $transaction->borrower->last_name }}</td>
                    <td>{{ $transaction->book->title }}</td>
                    <td>{{ $transaction->borrow_date->format('Y-m-d') }}</td>
                    <td>{{ $transaction->due_date->format('Y-m-d') }}</td>
                    <td>{{ $transaction->return_date ? $transaction->return_date->format('Y-m-d') : 'N/A' }}</td>
                    <td>
                        @if($transaction->status == 'Returned')
                            <span class="badge bg-success">Returned</span>
                        @elseif($transaction->status == 'Borrowed')
                            @if(\Carbon\Carbon::parse($transaction->due_date)->isPast())
                                <span class="badge bg-danger">Overdue</span>
                            @else
                                <span class="badge bg-warning text-dark">Borrowed</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">{{ $transaction->status }}</span>
                        @endif
                    </td>
                    <td>
                        @if($transaction->status == 'Borrowed')
                            <form action="{{ route('transactions.return', $transaction->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirm book return?');">
                                @csrf
                                <button class="btn btn-sm btn-success">Return</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
