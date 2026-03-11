@extends('layouts.master')
@section('title', 'Login Aplikasi')

@section('content')

    <style>
        .auth-wrapper {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .auth-header {
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            color: white;
            text-align: center;
            padding: 25px;
        }

        .btn-purple {
            background: #6f42c1;
            border: none;
            color: white;
        }

        .btn-purple:hover {
            background: #5b34a6;
        }

        .form-control {
            border-radius: 10px;
        }
    </style>

    <div class="auth-wrapper">

        <div class="col-md-5">

            <div class="card auth-card shadow-lg">

                <div class="auth-header">

                    <h4 class="mb-0 fw-bold">
                        Login Aplikasi
                    </h4>

                    <small>Silakan masuk ke akun Anda</small>

                </div>

                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">

                            <label class="fw-bold">Username</label>

                            <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="fw-bold">Password</label>

                            <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                                required>

                        </div>

                        <button type="submit" class="btn btn-purple w-100 fw-bold">
                            LOGIN
                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <small>
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="fw-bold">
                                Daftar sekarang
                            </a>
                        </small>

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
