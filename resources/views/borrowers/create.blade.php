@extends('layouts.app')

@section('header', 'Add Borrower')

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

        <form action="{{ route('borrowers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="borrower_number" class="form-label">Borrower Number</label>
                <input type="text" name="borrower_number" id="borrower_number" class="form-control" value="{{ old('borrower_number') }}" required>
            </div>
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label for="contact_number" class="form-label">Contact Number (11 digits)</label>
                <input type="text" name="contact_number" id="contact_number" class="form-control" value="{{ old('contact_number') }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Borrower</button>
            <a href="{{ route('borrowers.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
