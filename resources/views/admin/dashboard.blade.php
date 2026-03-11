@extends('layouts.master')
@section('title', 'Dashboard Admin')

@section('content')

    <style>
        .bg-purple {
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            color: white;
        }

        .bg-purple-dark {
            background: linear-gradient(135deg, #4c1d95, #6f42c1);
            color: white;
        }

        .bg-purple-soft {
            background: linear-gradient(135deg, #8b5cf6, #a78bfa);
            color: white;
        }

        .text-purple {
            color: #6f42c1;
        }

        .btn-purple {
            background: #6f42c1;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #5b34a6;
            color: white;
        }

        .badge-purple {
            background: #6f42c1;
            color: white;
        }
    </style>

    <div class="container mt-4 mb-5">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <div>
                <h2 class="fw-bold text-purple mb-0">Executive Dashboard</h2>
                <p class="text-muted mb-0">Pusat Kendali Sistem Informasi Pengaduan Masyarakat</p>
            </div>

            <div>
                <a href="{{ route('report.export') }}" class="btn btn-purple btn-lg shadow-sm rounded-pill px-4">
                    Download Laporan PDF
                </a>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="row mb-4">

            <div class="col-md-3 mb-3">
                <div class="card bg-purple shadow border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-uppercase fw-bold mb-1">Total Laporan</h6>
                        <h2 class="fw-bold">{{ $reports->count() }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-purple-dark shadow border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-uppercase fw-bold mb-1">Menunggu</h6>
                        <h2 class="fw-bold">{{ $reports->where('status', '0')->count() }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-purple-soft shadow border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-uppercase fw-bold mb-1">Diproses</h6>
                        <h2 class="fw-bold">{{ $reports->where('status', 'proses')->count() }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-purple shadow border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-uppercase fw-bold mb-1">Selesai</h6>
                        <h2 class="fw-bold">{{ $reports->where('status', 'selesai')->count() }}</h2>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL --}}
        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-purple">Daftar Pengaduan Masuk</h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Tanggal Lapor</th>
                                <th>Pelapor</th>
                                <th>Judul Laporan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($reports as $index => $item)
                                <tr>

                                    <td class="ps-4">
                                        <strong>{{ $index + 1 }}</strong>
                                    </td>

                                    <td>
                                        <small class="text-muted">
                                            {{ $item->created_at->format('d M Y, H:i') }} WIB
                                        </small>
                                    </td>

                                    <td>
                                        <span class="fw-bold">
                                            {{ $item->user->name }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ Str::limit($item->title, 40) }}
                                    </td>

                                    <td class="text-center">

                                        @if ($item->status == '0')
                                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                                Menunggu
                                            </span>
                                        @elseif($item->status == 'proses')
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                                Diproses
                                            </span>
                                        @else
                                            <span class="badge bg-success rounded-pill px-3 py-2">
                                                Selesai
                                            </span>
                                        @endif

                                    </td>

                                    <td class="text-center pe-4">

                                        <a href="{{ route('report.show', $item->id) }}"
                                            class="btn btn-purple btn-sm rounded-pill px-3 fw-bold">

                                            Proses Data

                                        </a>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
