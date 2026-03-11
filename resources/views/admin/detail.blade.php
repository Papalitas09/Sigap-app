@extends('layouts.master')
@section('title', 'Detail Laporan')

@section('content')

    <style>
        .header-purple {
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            color: white;
        }

        .header-purple-soft {
            background: linear-gradient(135deg, #8b5cf6, #a78bfa);
            color: white;
        }

        .btn-purple {
            background: #6f42c1;
            border: none;
            color: white;
        }

        .btn-purple:hover {
            background: #5b34a6;
            color: white;
        }

        .badge-purple {
            background: #6f42c1;
        }

        .chat-box {
            background: #f6f3ff;
            border-radius: 10px;
        }
    </style>


    <div class="row">

        {{-- DETAIL LAPORAN --}}
        <div class="col-md-7">

            <div class="card shadow border-0 rounded-4">

                <div class="card-header header-purple fw-bold">
                    Detail Pengaduan
                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th>Pelapor</th>
                            <td>: {{ $report->user->name }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal</th>
                            <td>: {{ $report->created_at->format('d M Y') }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>

                                @if ($report->status == '0')
                                    <span class="badge bg-danger rounded-pill px-3">
                                        Pending
                                    </span>
                                @elseif($report->status == 'proses')
                                    <span class="badge bg-warning text-dark rounded-pill px-3">
                                        Proses
                                    </span>
                                @else
                                    <span class="badge bg-success rounded-pill px-3">
                                        Selesai
                                    </span>
                                @endif

                            </td>
                        </tr>

                        <tr>
                            <th>Isi Laporan</th>
                            <td>: {{ $report->description }}</td>
                        </tr>

                    </table>

                    @if ($report->image)
                        <img src="{{ asset('storage/' . $report->image) }}" class="img-fluid rounded mt-3 shadow">
                    @endif

                </div>

            </div>

        </div>



        {{-- VERIFIKASI --}}
        <div class="col-md-5">

            <div class="card shadow border-0 rounded-4">

                <div class="card-header header-purple-soft fw-bold">
                    Verifikasi & Tanggapan
                </div>

                <div class="card-body">

                    {{-- FORM STATUS --}}
                    <form action="{{ route('report.update', $report->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="fw-bold">Bukti Foto (Opsional)</label>

                            <input type="file" name="image" class="form-control">

                        </div>


                        <div class="mb-3">

                            <label class="fw-bold">Ubah Status:</label>

                            <select name="status" class="form-select" onchange="this.form.submit()">

                                <option value="0" {{ $report->status == '0' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="proses" {{ $report->status == 'proses' ? 'selected' : '' }}>
                                    Proses
                                </option>

                                <option value="selesai" {{ $report->status == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>

                            <small class="text-muted">
                                *Status akan berubah otomatis
                            </small>

                        </div>

                    </form>


                    <hr>


                    {{-- FORM TANGGAPAN --}}
                    <form action="{{ route('response.store') }}" method="POST">

                        @csrf

                        <input type="hidden" name="report_id" value="{{ $report->id }}">

                        <div class="mb-3">

                            <label class="fw-bold">Berikan Tanggapan:</label>

                            <textarea name="response_text" class="form-control" rows="4" placeholder="Ketik balasan untuk warga..." required></textarea>

                        </div>

                        <button type="submit" class="btn btn-purple w-100 fw-bold">
                            KIRIM TANGGAPAN
                        </button>

                    </form>


                    {{-- CHAT HISTORY --}}
                    <div class="mt-4">

                        <h6 class="fw-bold">Riwayat Percakapan:</h6>

                        @if ($report->responses->count() > 0)

                            @foreach ($report->responses as $response)
                                <div class="chat-box p-3 mb-2">

                                    <small class="fw-bold text-dark">
                                        {{ $response->user->name }} (Admin)
                                    </small>

                                    <small class="text-muted float-end">
                                        {{ $response->created_at->diffForHumans() }}
                                    </small>

                                    <p class="mb-0 mt-1 text-dark small">
                                        {{ $response->response_text }}
                                    </p>

                                    @if ($response->image)
                                        <img src="{{ asset('storage/' . $response->image) }}" width="200"
                                            class="mt-2 rounded shadow">
                                    @endif

                                </div>
                            @endforeach
                        @else
                            <p class="text-center text-muted small">
                                Belum ada tanggapan.
                            </p>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
