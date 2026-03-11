<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIGAP 99.00</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- PWA --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#6f42c1">

    <style>
        body {
            background: #f6f3ff;
        }

        /* NAVBAR */
        .navbar-purple {
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* NAV LINK */
        .nav-link {
            color: white !important;
            transition: 0.2s;
        }

        .nav-link:hover {
            opacity: 0.8;
        }

        /* BUTTON */
        .btn-purple {
            background: #6f42c1;
            border: none;
            color: white;
        }

        .btn-purple:hover {
            background: #5b34a6;
            color: white;
        }

        /* LOGOUT BUTTON */
        .btn-logout {
            background: #dc3545;
            border: none;
        }

        /* CARD GLOBAL */
        .card {
            border-radius: 14px;
        }

        /* CONTAINER */
        .main-container {
            min-height: 80vh;
        }
    </style>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>

</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand navbar-dark navbar-purple shadow-sm mb-4">
        <div class="container">

            <a class="navbar-brand" href="/">
                SIGAP 99.00
            </a>

            <div class="collapse navbar-collapse">

                <ul class="navbar-nav ms-auto">

                    @guest

                        <li class="nav-item me-2">

                            <a class="btn btn-light btn-sm rounded-pill px-3 fw-semibold" href="{{ route('login') }}">

                                Login

                            </a>

                        </li>


                        <li class="nav-item">

                            <a class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold"
                                href="{{ route('register') }}">

                                Daftar

                            </a>

                        </li>

                    @endguest


                    {{-- USER LOGIN --}}
                    @auth

                        {{-- ADMIN --}}
                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link fw-bold" href="{{ route('admin.dashboard') }}">
                                    Dashboard Admin
                                </a>
                            </li>

                            {{-- WARGA --}}
                        @elseif(Auth::user()->role == 'warga')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.lapor') }}">
                                    Tulis Pengaduan
                                </a>
                            </li>
                        @endif


                        {{-- LOGOUT --}}
                        <li class="nav-item ms-2">

                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button class="btn btn-danger btn-sm rounded-pill px-3 mt-1">
                                    Logout
                                </button>

                            </form>

                        </li>

                    @endauth

                </ul>

            </div>
        </div>
    </nav>


    {{-- CONTENT --}}
    <div class="container main-container">

        @yield('content')

    </div>


</body>

</html>
