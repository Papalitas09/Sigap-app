@extends('layouts.master')
@section('title', 'Tulis Pengaduan')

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
        }

        .timeline-box {
            background: #f6f3ff;
            border-radius: 10px;
        }
    </style>


    {{-- WELCOME --}}
    <div class="alert border-0 shadow-sm mb-4" style="background:#f6f3ff;">

        <marquee scrollamount="7">

            👋 Selamat Datang,
            <strong>{{ Auth::user()->name }}</strong>!

            Silakan laporkan keluhan Anda dengan jujur dan sopan.
            Admin kami siaga 24 Jam untuk melayani Anda.

        </marquee>

    </div>


    <div class="row">


        {{-- FORM LAPOR --}}
        <div class="col-md-5">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow border-0 rounded-4">

                <div class="card-header header-purple fw-bold">
                    Tulis Laporan Baru
                </div>

                <div class="card-body">

                    <form action="{{ route('user.lapor.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="fw-bold">Judul Laporan</label>

                            <input type="text" name="title" class="form-control" placeholder="Contoh: Jalan Berlubang"
                                required>

                        </div>


                        <div class="mb-3">

                            <label class="fw-bold">Isi Keluhan</label>

                            <textarea name="description" class="form-control" rows="4" required></textarea>

                        </div>


                        <div class="mb-3">

                            <label class="fw-bold">Lokasi Kejadian</label>

                            <input type="text" name="location" id="location_text" class="form-control mb-2"
                                placeholder="Geser marker di peta..." required>

                            <div id="map" style="height:300px;border-radius:10px;border:1px solid #ddd;"></div>

                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">

                        </div>


                        <div class="mb-3">

                            <label class="fw-bold">Bukti Foto</label>

                            <input type="file" name="image" class="form-control">

                            <small class="text-muted">
                                Format JPG/PNG Maks 2MB
                            </small>

                        </div>


                        <button type="submit" class="btn btn-purple w-100 fw-bold">

                            KIRIM LAPORAN

                        </button>

                    </form>

                </div>
            </div>
        </div>



        {{-- RIWAYAT LAPORAN --}}
        <div class="col-md-7">

            <div class="card shadow border-0 rounded-4">

                <div class="card-header header-purple-soft fw-bold">
                    Riwayat Laporan Saya
                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>

                            <tr>

                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Status & Balasan</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($reports as $item)
                                <tr>

                                    <td>{{ $item->created_at->format('d M Y') }}</td>

                                    <td>{{ $item->title }}</td>

                                    <td style="min-width:300px;">

                                        {{-- STATUS --}}

                                        @if ($item->status == '0')
                                            <span class="badge bg-danger rounded-pill px-3">
                                                Menunggu
                                            </span>
                                        @elseif($item->status == 'proses')
                                            <span class="badge bg-warning text-dark rounded-pill px-3">
                                                Diproses
                                            </span>
                                        @else
                                            <span class="badge bg-success rounded-pill px-3">
                                                Selesai
                                            </span>
                                        @endif



                                        {{-- TIMELINE RESPONSE --}}

                                        @if ($item->responses->count() > 0)
                                            <div class="ps-3 mt-3">

                                                @foreach ($item->responses as $resp)
                                                    <div class="timeline-box p-3 mb-2">

                                                        <small class="text-purple fw-bold">
                                                            {{ $resp->created_at->format('d M Y H:i') }}
                                                        </small>

                                                        <p class="mb-1 small">
                                                            <strong>Petugas:</strong>
                                                            {{ $resp->response_text }}
                                                        </p>

                                                        @if ($resp->image)
                                                            <img src="{{ asset('storage/' . $resp->image) }}"
                                                                class="img-fluid rounded border" style="max-height:100px">
                                                        @endif

                                                    </div>
                                                @endforeach

                                            </div>
                                        @else
                                            <p class="text-muted small mt-2">
                                                Belum ada tindakan dari petugas
                                            </p>
                                        @endif


                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>


    {{-- MAP SCRIPT --}}
    <script>
        var map = L.map('map').setView([-6.200000, 106.816666], 13);

        L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }
        ).addTo(map);

        var marker = L.marker([-6.200000, 106.816666], {
            draggable: true
        }).addTo(map);

        function getAddress(lat, lng) {

            document.getElementById("location_text").value = "Mencari alamat...";

            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)

                .then(res => res.json())

                .then(data => {
                    document.getElementById("location_text").value = data.display_name;
                });

        }

        marker.on('dragend', function() {

            var coord = marker.getLatLng();

            document.getElementById("latitude").value = coord.lat;
            document.getElementById("longitude").value = coord.lng;

            getAddress(coord.lat, coord.lng);

        });
    </script>

@endsection
