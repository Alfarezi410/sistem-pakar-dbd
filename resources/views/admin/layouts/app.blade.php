<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Sistem Pakar DBD</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w: 260px;
            --navy: #0f172a;
            --navy-light: #1e293b;
            --navy-hover: #334155;
            --red: #dc2626;
            --red-light: #ef4444;
            --red-pale: #fef2f2;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-amber: #f59e0b;
            --accent-purple: #8b5cf6;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --white: #ffffff;
            --radius: 12px;
            --shadow: 0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
            --shadow-lg: 0 8px 32px rgba(0,0,0,.12);
        }

        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text-primary); display: flex; min-height: 100vh; overflow-x: hidden; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w); min-height: 100vh; background: var(--navy);
            display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-brand {
            padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: 12px;
        }
        .brand-icon {
            width: 44px; height: 44px; background: linear-gradient(135deg, var(--red), #991b1b);
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .brand-text h2 { color: #fff; font-size: 13px; font-weight: 700; line-height: 1.2; }
        .brand-text span { color: #94a3b8; font-size: 11px; }

        .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: auto; }
        .nav-label { padding: 12px 20px 6px; color: #475569; font-size: 10px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }

        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 20px; color: #94a3b8;
            text-decoration: none; font-size: 13.5px; font-weight: 500; transition: all .2s; border-left: 3px solid transparent; }
        .nav-item:hover { color: #fff; background: rgba(255,255,255,.05); }
        .nav-item.active { color: #fff; background: rgba(220,38,38,.15); border-left-color: var(--red); }
        .nav-item i { width: 18px; text-align: center; font-size: 14px; }

        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.08); }
        .sidebar-footer .nav-item { border-radius: 8px; border-left: none; }
        .sidebar-footer .nav-item:hover { background: rgba(239,68,68,.15); color: #f87171; }

        /* ── MAIN ── */
        .main-wrapper { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        /* ── TOPBAR ── */
        .topbar {
            height: 68px; background: var(--white); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; position: sticky; top: 0; z-index: 50; gap: 16px;
        }
        .topbar-left h1 { font-size: 20px; font-weight: 700; color: var(--text-primary); }
        .topbar-left p { font-size: 13px; color: var(--text-secondary); margin-top: 1px; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .date-filter { display: flex; align-items: center; gap: 8px; padding: 8px 14px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; color: var(--text-secondary); cursor: pointer; background: var(--white); }
        .date-filter i { color: var(--red); }

        .notif-btn { position: relative; width: 38px; height: 38px; border: 1px solid var(--border); border-radius: 8px; display: flex; align-items: center; justify-content: center; background: var(--white); cursor: pointer; color: var(--text-secondary); transition: all .2s; }
        .notif-btn:hover { border-color: var(--red); color: var(--red); }
        .notif-badge { position: absolute; top: -5px; right: -5px; width: 18px; height: 18px; background: var(--red); color: #fff; font-size: 10px; font-weight: 700; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--white); }

        .account-btn { display: flex; align-items: center; gap: 10px; padding: 6px 12px; border: 1px solid var(--border); border-radius: 8px; cursor: pointer; background: var(--white); transition: all .2s; }
        .account-btn:hover { border-color: var(--red-light); }
        .avatar { width: 32px; height: 32px; background: linear-gradient(135deg, var(--red), #991b1b); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 13px; }
        .account-info p { font-size: 13px; font-weight: 600; color: var(--text-primary); line-height: 1.2; }
        .account-info span { font-size: 11px; color: var(--text-secondary); }

        /* ── CONTENT ── */
        .content { flex: 1; padding: 28px; }

        /* ── FOOTER ── */
        .admin-footer { padding: 16px 28px; border-top: 1px solid var(--border); background: var(--white); display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-secondary); }

        /* ── CARDS ── */
        .card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border); }
        .card-header { padding: 18px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 15px; font-weight: 600; color: var(--text-primary); }
        .card-body { padding: 22px; }

        /* ── BADGES ── */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-danger { background: #fef2f2; color: #dc2626; }
        .badge-warning { background: #fffbeb; color: #d97706; }
        .badge-success { background: #f0fdf4; color: #16a34a; }
        .badge-info { background: #eff6ff; color: #2563eb; }
        .badge-secondary { background: #f1f5f9; color: #475569; }

        /* ── BTNS ── */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; border: none; cursor: pointer; transition: all .2s; text-decoration: none; }
        .btn-primary { background: var(--red); color: #fff; }
        .btn-primary:hover { background: #b91c1c; }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text-secondary); }
        .btn-outline:hover { border-color: var(--red); color: var(--red); }
        .btn-sm { padding: 5px 12px; font-size: 12px; }
        .btn-icon { width: 32px; height: 32px; padding: 0; justify-content: center; border-radius: 6px; }

        /* ── SELECT ── */
        select { appearance: none; padding: 7px 28px 7px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; color: var(--text-secondary); background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center; cursor: pointer; }

        /* ── TABLE ── */
        table { width: 100%; border-collapse: collapse; }
        thead th { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--text-secondary); padding: 10px 16px; background: var(--bg); border-bottom: 1px solid var(--border); text-align: left; }
        tbody td { padding: 13px 16px; border-bottom: 1px solid var(--border); font-size: 13.5px; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🦟</div>
        <div class="brand-text">
            <h2>Sistem Pakar</h2>
            <span>Deteksi Penyakit DBD</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="#" class="nav-item {{ request()->routeIs('admin.consultation.*') ? 'active' : '' }}">
            <i class="fas fa-stethoscope"></i> Konsultasi
        </a>

        <div class="nav-label">Basis Pengetahuan</div>
        <a href="#" class="nav-item"><i class="fas fa-virus"></i> Data Gejala</a>
        <a href="#" class="nav-item"><i class="fas fa-disease"></i> Data Penyakit</a>
        <a href="#" class="nav-item"><i class="fas fa-code-branch"></i> Aturan (Rule)</a>
        <a href="#" class="nav-item"><i class="fas fa-percent"></i> Nilai Certainty Factor</a>
        <a href="#" class="nav-item"><i class="fas fa-brain"></i> Basis Pengetahuan</a>
        <a href="#" class="nav-item"><i class="fas fa-notes-medical"></i> Rekomendasi</a>

        <div class="nav-label">Manajemen</div>
        <a href="#" class="nav-item"><i class="fas fa-users"></i> Pengguna</a>
        <a href="#" class="nav-item"><i class="fas fa-history"></i> Riwayat Konsultasi</a>
        <a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> Laporan & Statistik</a>

        <div class="nav-label">Sistem</div>
        <a href="#" class="nav-item"><i class="fas fa-cog"></i> Pengaturan Sistem</a>
        <a href="#" class="nav-item"><i class="fas fa-database"></i> Backup & Restore</a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('admin.logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrapper">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <h1>@yield('page-title', 'Dashboard Admin')</h1>
            <p>@yield('page-subtitle', 'Selamat datang, Admin!')</p>
        </div>

        <div class="topbar-right">
            <!-- Date Filter -->
            <div class="date-filter">
                <i class="fas fa-calendar-alt"></i>
                <span id="date-display">Apr 25 – Mei 1, 2026</span>
                <i class="fas fa-chevron-down" style="font-size:10px;"></i>
            </div>

            <!-- Notifikasi -->
            <div class="notif-btn" title="Notifikasi">
                <i class="fas fa-bell"></i>
                <span class="notif-badge">3</span>
            </div>

            <!-- Account -->
            <div class="account-btn">
                <div class="avatar">A</div>
                <div class="account-info">
                    <p>Admin</p>
                    <span>Super Admin</span>
                </div>
                <i class="fas fa-chevron-down" style="font-size:10px; color:#94a3b8;"></i>
            </div>

            <!-- Mobile menu toggle -->
            <button onclick="document.getElementById('sidebar').classList.toggle('open')" style="display:none; background:none; border:none; font-size:20px; cursor:pointer; color:#64748b;" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="admin-footer">
        <span>© 2024 Sistem Pakar Deteksi Penyakit DBD</span>
        <span>Versi 1.0.0</span>
    </footer>
</div>

<style>
@media (max-width:1024px) {
    #menu-toggle { display:flex !important; }
}
</style>

@stack('scripts')
</body>
</html>
