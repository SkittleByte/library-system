@extends('layouts.app')

@section('content')
    <style>
        /* Reset body background for this page */
        body {
            background-color: #f4f6f9;
            margin: 0;
            overflow-x: hidden;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
            margin: -20px;
            /* Counteract layouts.app main-content padding */
            width: calc(100% + 40px);
        }

        .login-left {
            flex: 1.2;
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)), url('{{ asset('images/library_bg.png') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5rem;
            color: white;
            position: relative;
        }

        .login-right {
            flex: 1;
            background-color: #fafafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            border-radius: 80px 0 0 80px;
            margin-left: -60px;
            z-index: 10;
            box-shadow: -15px 0 40px rgba(0, 0, 0, 0.15);
        }

        /* Subtle background pattern for the right side */
        .login-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.02;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>');
            background-size: 150px;
            background-repeat: repeat;
            z-index: -1;
            border-radius: 80px 0 0 80px;
        }

        .login-card {
            background: white;
            padding: 3rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            width: 100%;
            max-width: 440px;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            background: #1e3a8a;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto 1.5rem;
        }

        .left-brand-icon {
            font-size: 45px;
            margin-bottom: 1.5rem;
        }

        .login-left h1 {
            font-weight: 700;
            font-size: 3.5rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .divider {
            width: 60px;
            height: 4px;
            background-color: #d97706;
            margin: 1.5rem 0;
            border-radius: 2px;
        }

        .login-left p.desc {
            font-size: 1.1rem;
            color: #e2e8f0;
            line-height: 1.7;
            max-width: 400px;
            margin-bottom: 4rem;
        }

        .quote-box {
            font-style: italic;
            color: #cbd5e1;
            max-width: 350px;
            font-family: Georgia, serif;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .quote-mark {
            color: #d97706;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .form-control {
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: #64748b;
            z-index: 5;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
            z-index: 5;
            background: none;
            border: none;
            padding: 0;
        }

        .btn-login {
            background-color: #1e3a8a;
            border: none;
            padding: 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 0.5rem;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            background-color: #172554;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.8rem;
            color: #334155;
            margin-bottom: 0.4rem;
            text-transform: capitalize;
        }

        .copyright {
            text-align: center;
            margin-top: 2.5rem;
            font-size: 0.85rem;
            color: #94a3b8;
        }

        @media (max-width: 991px) {
            .login-container {
                flex-direction: column;
                margin: 0;
                width: 100%;
            }

            .login-left {
                padding: 4rem 2rem;
                min-height: 50vh;
            }

            .login-right {
                border-radius: 40px 40px 0 0;
                margin-left: 0;
                margin-top: -40px;
                padding: 4rem 1.5rem;
            }
        }
    </style>

    <div class="login-container">
        <div class="login-left">
            <div class="left-brand-icon">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <h1>Library System</h1>
            <div class="divider"></div>
            <p class="desc">
                Manage books, borrowers, and transactions efficiently.<br>
                Smart. Simple. Reliable.
            </p>

            <div class="quote-box">
                <span class="quote-mark">"</span>
                A library is a place where minds grow and knowledge never ends.
                <span class="quote-mark">"</span>
            </div>
        </div>

        <div class="login-right">
            <div class="login-card">
                <div class="brand-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h3 class="text-center fw-bold text-dark mb-1">Welcome Back</h3>
                <p class="text-center text-muted mb-4 pb-2" style="font-size: 0.9rem;">Sign in to access your library system
                </p>

                @if($errors->any())
                    <div class="alert alert-danger rounded-3 py-2 px-3 mb-4" style="font-size: 0.9rem;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="login" class="form-label">Username or Email</label>
                        <div class="position-relative">
                            <i class="fa-regular fa-user input-icon"></i>
                            <input type="text" name="login" id="login" class="form-control shadow-none"
                                placeholder="Enter your username or email" value="{{ old('login') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="position-relative">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input type="password" name="password" id="password" class="form-control shadow-none"
                                style="padding-right: 2.5rem;" placeholder="Enter your password" required>
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="fa-regular fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>



                    <button type="submit" class="btn btn-primary w-100 btn-login shadow-sm">
                        <i class="fa-solid fa-lock me-2"></i> Login
                    </button>
                </form>

                <div class="copyright">
                    &copy; {{ date('Y') }} Library System. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function (e) {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            if (isPassword) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
@endsection