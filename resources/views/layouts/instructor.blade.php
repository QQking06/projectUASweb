{{-- resources/views/layouts/instructor.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Instruktur - Sekolah Musik')</title>

  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    :root{
      --blue-primary: #4B6BFB;
      --blue-primary-600: #3A5AEB;
      --sidebar-bg: #ffffff;
      --sidebar-border: #E5E7EB;
      --muted: #6B7280;
      --card-border: #E5E7EB;
    }

    html,body {
      height: 100%;
      background: #F8F9FB;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
    }

    .app {
      min-height: 100vh;
      display:flex;
    }

    /* SIDEBAR */
    .sidebar {
      width: 280px;
      background: var(--sidebar-bg);
      border-right: 1px solid var(--sidebar-border);
      display:flex;
      flex-direction:column;
    }

    .sidebar .logo {
      padding: 1.5rem;
      border-bottom: 1px solid var(--sidebar-border);
    }

    .brand-title { color:#1E1E1E; font-weight:600; font-size:1rem; }
    .brand-sub { color:var(--muted); font-size:.875rem; }

    .menu-list { padding:1rem; display:flex; flex-direction:column; gap:.5rem; }

    .menu-btn {
      display:flex;
      align-items:center;
      gap:.75rem;
      padding:.65rem .9rem;
      border-radius:12px;
      color:#374151;
      background:transparent;
      text-decoration:none;
      font-weight:500;
      transition: all .12s ease;
    }

    .menu-btn:hover { background:#F3F4F6; color:#111827; }

    .menu-btn.active {
      background: var(--blue-primary);
      color:#fff !important;
    }

    .icon-wrap {
      width:28px;
      height:28px;
      display:flex;
      align-items:center;
      justify-content:center;
      border-radius:8px;
    }

    .icon-size {
      width:20px;
      height:20px;
    }

    /* MAIN + HEADER */
    .main { flex:1; display:flex; flex-direction:column; }
    .topbar {
      background:#fff;
      border-bottom:1px solid var(--card-border);
      padding:1rem 1.5rem;
    }
    .page-title { font-size:1.05rem; font-weight:600; color:#1E1E1E; }
    .page-sub { color:var(--muted); font-size:.92rem; }

    .avatar {
      width:40px;
      height:40px;
      border-radius:50%;
      background:#7C83FD;
      color:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      font-weight:600;
    }

    .content { padding:2rem; flex:1; }

    .menu-icon {
    display: block;
    object-fit: contain;
}

/* PER ICON — tinggal sesuaikan agar SEIMBANG */
.icon-grade { width: 22px; height: 22px; }
.icon-users     { width: 22px; height: 22px; }
.icon-attendance   { width: 24px; height: 24px; } /* musik biasanya kecil */
.icon-schedule  { width: 23px; height: 23px; }
.icon-history   { width: 22px; height: 22px; }
.icon-report    { width: 21px; height: 21px; }
.icon-setting   { width: 22px; height: 22px; }

/* JIKA ADA ICON YANG TERLIHAT TURUN/NAIK: */
/* contoh:
.icon-courses { transform: translateY(1px); }
*/

.menu-btn.active .menu-icon {
    filter: brightness(1000%); /* biar icon putih saat active */
}
.menu-btn.active .menu-icon {
    filter: invert(1) brightness(2);
}

  </style>
</head>
<body>

<div class="app">

  <!-- SIDEBAR -->
  <aside class="sidebar">

    <!-- LOGO (Sudah Diubah – Lucide 'music') -->
    <div class="logo d-flex align-items-center">
      <div style="width:40px; height:40px; background:var(--blue-primary); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-right:.75rem;">
        <i data-lucide="music" style="width:22px; height:22px; color:white;"></i>
      </div>

      <div>
        <div class="brand-title">Sekolah Musik</div>
        <div class="brand-sub">Harmony</div>
      </div>
    </div>

    <!-- MENU -->
    <nav class="menu-list">

      <a href="{{ route('instructor.schedule') }}"
        class="menu-btn {{ request()->is('instructor/schedule') ? 'active' : '' }}">
        <span class="icon-wrap">
        <img src="/icons/schedule.svg" class="menu-icon icon-schedule" alt="Schedule">
    </span>
        Jadwal Mengajar
      </a>

      <a href="{{ route('instructor.students.index') }}"
        class="menu-btn {{ request()->is('instructor/students*') ? 'active' : '' }}">
        <span class="icon-wrap">
        <img src="/icons/users.svg" class="menu-icon icon-users" alt="Users">
    </span>
        Daftar Siswa
      </a>

      <a href="{{ route('instructor.attendance') }}"
        class="menu-btn {{ request()->is('instructor/attendance') ? 'active' : '' }}">
        <span class="icon-wrap">
          <span class="icon-wrap">
        <img src="/icons/attendance.svg" class="menu-icon icon-attendance" alt="Attendance">
    </span>
        </span>
        Absensi
      </a>

      <a href="{{ route('instructor.grades') }}"
        class="menu-btn {{ request()->is('instructor/grades*') ? 'active' : '' }}">
        <span class="icon-wrap">
        <img src="/icons/grade.svg" class="menu-icon icon-grade" alt="Grades">
    </span>
        Penilaian & Catatan
      </a>

      <a href="{{ route('instructor.history') }}"
        class="menu-btn {{ request()->is('instructor/history') ? 'active' : '' }}">
        <span class="icon-wrap">
        <img src="/icons/history.svg" class="menu-icon icon-history" alt="History">
    </span>
        Riwayat Mengajar
      </a>

      <a href="{{ route('instructor.profile') }}"
        class="menu-btn {{ request()->is('instructor/profile') ? 'active' : '' }}">
        <span class="icon-wrap">
        <img src="/icons/setting.svg" class="menu-icon icon-setting" alt="Setting">
    </span>
        Profil
      </a>

    </nav>

    <!-- LOGOUT -->
    <div class="menu-logout p-3 mt-auto">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="menu-btn" style="color:#dc2626;">
          <span class="icon-wrap">
            <svg class="icon-size" viewBox="0 0 24 24"><path d="M16 17l5-5-5-5M21 12H9" stroke="#dc2626" stroke-width="1.5"/></svg>
          </span>
          Logout
        </button>
      </form>
    </div>

  </aside>

  <!-- MAIN -->
  <main class="main">

    <!-- TOPBAR -->
    <header class="topbar d-flex justify-content-between align-items-center">
      <div>
        <h2 class="page-title">@yield('page_title', 'Dashboard')</h2>
        <div class="page-sub">Selamat datang, {{ Auth::user()->name ?? 'Instruktur' }}</div>
      </div>

      <div class="avatar">
        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
      </div>
    </header>

    <!-- CONTENT -->
    <div class="content">
      @yield('content')
    </div>

  </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>
