@extends('layouts.master')
@section('title', 'Daftar Akun Warga')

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
            padding: 25px;
            text-align: center;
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

        <div class="col-md-6">

            <div class="card auth-card shadow-lg">

                <div class="auth-header">

                    <h4 class="fw-bold mb-0">
                        Registrasi Warga
                    </h4>

                    <small>Buat akun untuk mengirim pengaduan</small>

                </div>

                <div class="card-body p-4">

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="fw-bold">NIK</label>

                                <input type="number" name="nik" class="form-control" placeholder="Masukkan NIK"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="fw-bold">No. Telepon</label>

                                <input type="number" name="telp" class="form-control" placeholder="08xxxx" required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="fw-bold">Nama Lengkap</label>

                            <input type="text" name="name" class="form-control" placeholder="Nama sesuai KTP"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="fw-bold">Username</label>

                            <input type="text" name="username" class="form-control" placeholder="Buat username unik"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="fw-bold">Password</label>

                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter"
                                required>

                        </div>

                        <button type="submit" class="btn btn-purple w-100 fw-bold">
                            DAFTAR SEKARANG
                        </button>

                        <div class="text-center mt-3">

                            <small>
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="fw-bold">
                                    Login disini
                                </a>
                            </small>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection
