<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title') - Instruktur | Sekolah Musik Harmony</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="d-flex">

    <!-- Sidebar -->
    <aside class="sidebar bg-white border-end">
        <div class="p-4 border-bottom d-flex align-items-center gap-3">
            <div class="logo-square">
                <!-- Ikon musik -->
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                     viewBox="0 0 24 24" stroke="white" fill="none" stroke-width="1.5">
                    <path d="M9 17V5l12-2v12" />
                    <circle cx="6" cy="18" r="3" />
                    <circle cx="18" cy="16" r="3" />
                </svg>
            </div>
            <div>
                <div class="fw-semibold text-dark">Sekolah Musik</div>
                <div class="text-muted small">Harmony</div>
            </div>
        </div>

        <nav class="mt-3">

            <a href="{{ url('/instructor/schedule') }}"
               class="sidebar-link @if(request()->is('instructor/schedule')) active @endif">
                <span>📅</span> Jadwal Mengajar
            </a>

            <a href="{{ url('/instructor/students') }}"
               class="sidebar-link @if(request()->is('instructor/students')) active @endif">
                <span>👥</span> Daftar Siswa
            </a>

            <a href="{{ url('/instructor/grades') }}"
               class="sidebar-link @if(request()->is('instructor/grades')) active @endif">
                <span>📝</span> Penilaian & Catatan
            </a>

            <a href="{{ url('/instructor/history') }}"
               class="sidebar-link @if(request()->is('instructor/history')) active @endif">
                <span>📖</span> Riwayat Mengajar
            </a>

            <a href="{{ url('/instructor/profile') }}"
               class="sidebar-link @if(request()->is('instructor/profile')) active @endif">
                <span>⚙️</span> Profil
            </a>

            <a href="{{ route('logout') }}" class="sidebar-link text-danger mt-4">
                <span>⎋</span> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1">

        <!-- Header -->
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-semibold">@yield('page_title')</h4>
                <small class="text-muted">Selamat datang, {{ auth()->user()->name }}</small>
            </div>

            <div class="avatar-circle">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </header>

        <!-- Content -->
        <section class="p-4">
            @yield('content')
        </section>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
