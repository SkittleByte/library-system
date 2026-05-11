<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #212529;
            color: #fff;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover, .sidebar a.active {
            color: #fff;
            background-color: #343a40;
            border-radius: 4px;
        }
        .main-content {
            padding: 20px;
        }
    </style>
</head>
<body>

@auth
<div class="d-flex">
    <div class="sidebar p-3" style="width: 250px;">
        <h4 class="text-center mb-4"><i class="fas fa-book-open"></i> Library Sys</h4>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}"><i class="fas fa-book me-2"></i> Books</a>
            <a href="{{ route('borrowers.index') }}" class="{{ request()->routeIs('borrowers.*') ? 'active' : '' }}"><i class="fas fa-users me-2"></i> Borrowers</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="fas fa-user-cog me-2"></i> Users</a>
            <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.index', 'transactions.create') ? 'active' : '' }}"><i class="fas fa-exchange-alt me-2"></i> Transactions</a>
            <a href="{{ route('transactions.overdue') }}" class="{{ request()->routeIs('transactions.overdue') ? 'active' : '' }}"><i class="fas fa-exclamation-triangle me-2"></i> Overdue</a>
            <hr>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none w-100 text-start" style="color: #adb5bd; padding: 10px 15px;"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
            </form>
        </nav>
    </div>

    <div class="main-content flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>@yield('header')</h4>
            <div>
                <span class="me-3">Welcome, {{ auth()->user()->full_name }}</span>
            </div>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>
@else
    @yield('content')
@endauth

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
