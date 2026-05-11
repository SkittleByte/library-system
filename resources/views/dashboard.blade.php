@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 h-100">
            <div class="card-body">
                <h5 class="card-title">Total Books</h5>
                <h2>{{ $totalBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 h-100">
            <div class="card-body">
                <h5 class="card-title">Available Books</h5>
                <h2>{{ $availableBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3 h-100">
            <div class="card-body">
                <h5 class="card-title">Borrowed Books</h5>
                <h2>{{ $borrowedBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-danger mb-3 h-100">
            <div class="card-body">
                <h5 class="card-title">Overdue Books</h5>
                <h2>{{ $overdueBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-info mb-3 h-100">
            <div class="card-body">
                <h5 class="card-title">Registered Borrowers</h5>
                <h2>{{ $totalBorrowers ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection
