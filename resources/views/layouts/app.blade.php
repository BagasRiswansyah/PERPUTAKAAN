<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">📚 Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    @auth
                        <!-- {{-- MENU UNTUK SEMUA USER  --}} -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/home') }}">🏠 Beranda</a>
                        </li>

                        <!-- {{-- USER BIASA (role = "user") --}} -->
                        @if(Auth::user()->role == 'user')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.daftar.buku') }}">📚 Daftar Buku</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.baca.buku') }}">📚 Baca Buku</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/tentang') }}">ℹ️ Tentang</a>
                            </li>
                            
                        @endif

                        <!-- {{-- ADMIN --}} -->
                        @if(Auth::user()->role == 'admin')
                        <li>
                            <a class="nav-link" href="{{ route('buku_digital.index') }}">📚 Baca Buku </a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('peminjaman_user.index') }}">📘 List buku dipinjam</a>
                        </li>    
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/buku') }}">📚 Daftar Buku</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/peminjaman') }}">📅 Peminjaman</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/anggota') }}">👥 Anggota</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/tentang') }}">ℹ️ Tentang</a>
                        </li>
                        @endif

                        {{-- MENU DROPDOWN USER --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('/profile') }}">👤 Profil</a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        🚪 Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>

                    @endauth

                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">🔑 Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">📝 Register</a></li>
                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
