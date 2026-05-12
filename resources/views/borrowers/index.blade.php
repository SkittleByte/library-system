@extends('layouts.app')

@section('header', 'Borrowers')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Borrower List</h5>
        <a href="{{ route('borrowers.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Borrower</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Borrower No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Currently Borrowed</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowers as $borrower)
                <tr>
                    <td>{{ $borrower->id }}</td>
                    <td>{{ $borrower->borrower_number }}</td>
                    <td>{{ $borrower->first_name }} {{ $borrower->last_name }}</td>
                    <td>{{ $borrower->email }}</td>
                    <td>{{ $borrower->contact_number }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ $borrower->transactions()->where('status', 'Borrowed')->count() }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('borrowers.edit', $borrower->id) }}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('borrowers.destroy', $borrower->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this borrower?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
