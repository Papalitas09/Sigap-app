@extends('layouts.master')
@section('title', 'Beranda')

@section('content')

    <style>
        .hero-section {
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            color: white;
            border-radius: 20px;
        }

        .btn-purple-light {
            background: white;
            color: #6f42c1;
            font-weight: bold;
            border: none;
        }

        .btn-purple-light:hover {
            background: #f3f0ff;
            color: #6f42c1;
        }

        .btn-outline-purple {
            border: 2px solid white;
            color: white;
        }

        .btn-outline-purple:hover {
            background: white;
            color: #6f42c1;
        }
    </style>


    <div class="container mt-5">

        <div class="hero-section p-5 shadow-lg text-center">

            <h1 class="display-5 fw-bold mb-3">

                SIGAP
                <br>

                Sistem Informasi Pengaduan

            </h1>


            <p class="col-md-8 mx-auto fs-5 mb-4">

                Sampaikan keluhan, saran, dan aspirasi Anda mengenai
                infrastruktur dan layanan publik di lingkungan kita.

                Cepat • Aman • Transparan

            </p>


            <div class="mt-4">

                <a href="{{ route('user.lapor') }}" class="btn btn-purple-light btn-lg px-4 rounded-pill shadow">

                    Tulis Pengaduan

                </a>


                @guest

                    <a href="{{ route('register') }}" class="btn btn-outline-purple btn-lg px-4 ms-2 rounded-pill">

                        Daftar Akun

                    </a>

                @endguest

            </div>

        </div>


        {{-- SECTION INFO --}}
        <div class="row mt-5 text-center">

            <div class="col-md-4">

                <div class="card shadow border-0 rounded-4 p-4">

                    <h4 class="text-purple">Cepat</h4>

                    <p class="text-muted">
                        Laporkan masalah hanya dalam beberapa menit melalui sistem online.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card shadow border-0 rounded-4 p-4">

                    <h4 class="text-purple">Transparan</h4>

                    <p class="text-muted">
                        Anda dapat melihat proses penanganan laporan secara langsung.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card shadow border-0 rounded-4 p-4">

                    <h4 class="text-purple">Terpercaya</h4>

                    <p class="text-muted">
                        Laporan akan ditangani oleh petugas yang bertanggung jawab.
                    </p>

                </div>

            </div>

        </div>

    </div>

@endsection
