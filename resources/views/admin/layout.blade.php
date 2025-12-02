<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title') - Admin | Sekolah Musik Harmony</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">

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

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link @if(request()->is('admin/dashboard')) active @endif">
                <i data-lucide="layout-dashboard" class="icon"></i>
                Dashboard
            </a>

            <!-- USERS -->
            <a href="{{ route('admin.users.index') }}"
               class="sidebar-link @if(request()->is('admin/users*')) active @endif">
                <i data-lucide="users" class="icon"></i>
                Data Pengguna
            </a>

            <!-- COURSES -->
            <a href="{{ route('admin.courses.index') }}"
               class="sidebar-link @if(request()->is('admin/courses*')) active @endif">
                <i data-lucide="music-2" class="icon"></i>
                Kursus
            </a>

            <!-- CLASSES -->
            <a href="{{ route('admin.classes.index') }}"
               class="sidebar-link @if(request()->is('admin/classes*')) active @endif">
                <i data-lucide="calendar" class="icon"></i>
                Jadwal Kelas
            </a>

            <!-- PAYMENTS -->
            <a href="{{ route('admin.payments.index') }}"
               class="sidebar-link @if(request()->is('admin/payments*')) active @endif">
                <i data-lucide="dollar-sign" class="icon"></i>
                Pembayaran
            </a>

            <!-- REPORTS -->
            <a href="{{ route('admin.reports.index') }}"
               class="sidebar-link @if(request()->is('admin/reports*')) active @endif">
                <i data-lucide="file-text" class="icon"></i>
                Laporan
            </a>

            <!-- SETTINGS -->
            <a href="{{ route('admin.settings.index') }}"
               class="sidebar-link @if(request()->is('admin/settings*')) active @endif">
                <i data-lucide="settings" class="icon"></i>
                Pengaturan
            </a>

            <!-- LOGOUT (POST) -->
            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="sidebar-link text-danger w-100 text-start">
                    <i data-lucide="log-out" class="icon"></i>
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1">

        <!-- Header -->
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-semibold">@yield('page_title')</h4>
                <small class="text-muted">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</small>
            </div>

            <div class="avatar-circle">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
        </header>

        <!-- Page Content -->
        <section class="p-4">
            @yield('content')
        </section>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>

</body>
</html>
