<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Sistem Pakar DBD')</title>
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    <!-- Tailwind CSS Customization -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        red: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        },
                        blue: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <style>
        .sidebar-active {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
        }
        
        .sidebar-item {
            color: #4b5563;
            transition: all 0.2s;
        }
        
        .sidebar-item:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .stat-card {
            transition: transform 0.2s ease-in-out;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }

        /* Dark Mode Overrides */
        .dark .bg-white { background-color: #1f2937 !important; }
        .dark .bg-gradient-to-br { background-image: linear-gradient(to bottom right, #111827, #1f2937) !important; }
        .dark .border-b, .dark .border-gray-100 { border-color: #374151 !important; }
        .dark .text-gray-900, .dark .text-gray-800 { color: #f9fafb !important; }
        .dark .text-gray-700, .dark .text-gray-600, .dark .text-gray-500 { color: #d1d5db !important; }
        .dark .sidebar-item:hover { background-color: #374151 !important; color: #f9fafb !important; }
        .dark .sidebar-active { background-color: #0f172a !important; color: #38bdf8 !important; }
        .dark .bg-blue-50 { background-color: #1e293b !important; }
        .dark .border-blue-100 { border-color: #334155 !important; }
        .dark .bg-gray-100 { background-color: #374151 !important; }
        .dark .bg-gray-50, .dark .bg-gray-50\/50 { background-color: #374151 !important; }
        .dark thead th { color: #e5e7eb !important; }
        
        /* Dark Mode Input & Select styles */
        .dark input, .dark select, .dark textarea {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
            color: #f9fafb !important;
        }
        .dark input::placeholder, .dark textarea::placeholder {
            color: #9ca3af !important;
        }
        .dark label {
            color: #e5e7eb !important;
        }
        
        /* Settings Category Dark Mode Navigation Links */
        .dark .settings-nav-item:not(.active) {
            color: #d1d5db !important;
        }
        .dark .settings-nav-item:not(.active):hover {
            background-color: #374151 !important;
            color: #f9fafb !important;
        }
        
        /* Table Row Hover Green Theme Effect */
        tbody tr {
            transition: background-color 0.15s ease-in-out;
        }
        tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.04) !important;
        }
        .dark tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.12) !important;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-blue-50 to-teal-50 min-h-screen transition-colors duration-300">
    <div class="flex h-screen overflow-hidden">
        <!-- Overlay for mobile -->
        <div id="mobile-overlay" onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); this.classList.add('hidden');" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

        <!-- Sidebar -->
        <div id="sidebar" class="fixed md:static inset-y-0 left-0 w-64 bg-white flex-shrink-0 shadow-xl z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/dbd_logo.png') }}" alt="Logo" class="h-10 w-10 rounded-lg bg-blue-50 p-1 shadow-sm object-contain flex-shrink-0">
                    <div>
                        <h1 class="text-sm font-bold text-gray-900 tracking-wide">SISTEM PAKAR</h1>
                        <p class="text-xs text-teal-600 font-semibold">DETEKSI DINI DBD</p>
                    </div>
                </div>
                <button onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); document.getElementById('mobile-overlay').classList.add('hidden');" class="md:hidden text-gray-500 hover:text-gray-900">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="mt-6">
                <div class="px-4">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-2 {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        <span>DASHBOARD</span>
                    </a>
                    
                    <a href="{{ route('admin.consultations') }}" 
                       class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-2 {{ request()->routeIs('admin.consultations') ? 'sidebar-active' : '' }}">
                        <i class="fas fa-stethoscope mr-3"></i>
                        <span>KONSULTASI</span>
                    </a>
                    
                    <div class="mt-4 mb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Basis Pengetahuan</div>
                    <a href="{{ route('admin.symptoms.index') }}" 
                       class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-2 {{ request()->routeIs('admin.symptoms.*') ? 'sidebar-active' : '' }}">
                        <i class="fas fa-notes-medical mr-3"></i>
                        <span>MANAJEMEN GEJALA</span>
                    </a>
                    
                    <a href="{{ route('admin.rules.index') }}" 
                       class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-2 {{ request()->routeIs('admin.rules.*') ? 'sidebar-active' : '' }}">
                        <i class="fas fa-project-diagram mr-3"></i>
                        <span>BASIS ATURAN</span>
                    </a>
                    
                    <a href="{{ route('admin.reports') }}" 
                       class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-2 {{ request()->routeIs('admin.reports') ? 'sidebar-active' : '' }}">
                        <i class="fas fa-chart-bar mr-3"></i>
                        <span>STATISTIK & LAPORAN</span>
                    </a>
                    
                    <a href="{{ route('admin.settings') }}" 
                       class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-2 {{ request()->routeIs('admin.settings') ? 'sidebar-active' : '' }}">
                        <i class="fas fa-cog mr-3"></i>
                        <span>PENGATURAN</span>
                    </a>
                </div>
                
                <!-- System Info -->
                <div class="mt-8 px-4">
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <i class="fas fa-sync-alt mr-2 text-blue-400"></i>
                            <span>SISTEM UPDATE:</span>
                        </div>
                        <p class="text-gray-800 font-semibold">12 Nov 2024</p>
                        
                        <div class="flex items-center text-sm text-gray-500 mt-3 mb-2">
                            <i class="fas fa-database mr-2 text-teal-400"></i>
                            <span>BASIS ATURAN AKTIF:</span>
                        </div>
                        <p class="text-gray-800 font-semibold">85</p>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden w-full relative">
            <!-- Top Header -->
            <header class="bg-transparent relative z-20">
                <div class="flex items-center justify-between px-4 md:px-6 py-4">
                    <div class="flex items-center gap-3">
                        <button onclick="document.getElementById('sidebar').classList.remove('-translate-x-full'); document.getElementById('mobile-overlay').classList.remove('hidden');" class="md:hidden text-gray-600 hover:text-gray-900">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div class="hidden sm:block">
                            <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                            <p class="text-gray-600 text-sm">@yield('page-subtitle', 'Sistem Pakar Deteksi Dini DBD')</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2 md:space-x-4">
                        <!-- Dark Mode Toggle -->
                        <button id="dark-mode-toggle" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors focus:outline-none dark:text-gray-300 dark:hover:text-white" title="Ganti Tema">
                            <i class="fas fa-moon text-xl id-moon"></i>
                            <i class="fas fa-sun text-xl id-sun hidden"></i>
                        </button>

                        @php
                            $todayConsultationsCount = \App\Models\Consultation::whereDate('created_at', \Carbon\Carbon::today())->count();
                            $todayConsultations = \App\Models\Consultation::whereDate('created_at', \Carbon\Carbon::today())->latest()->take(5)->get();
                        @endphp
                        <!-- Notifications -->
                        <div class="relative inline-block text-left">
                            <button id="notification-bell" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors focus:outline-none dark:text-gray-300 dark:hover:text-white" title="Notifikasi">
                                <i class="fas fa-bell text-xl"></i>
                                @if($todayConsultationsCount > 0)
                                <span class="absolute top-0 right-0 bg-teal-500 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center shadow">{{ $todayConsultationsCount }}</span>
                                @endif
                            </button>
                            
                            <!-- Dropdown -->
                            <div id="notification-dropdown" class="hidden fixed md:absolute left-4 right-4 md:left-auto md:right-0 top-[70px] md:top-auto mt-2 md:w-80 w-auto bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 py-2 z-50 transition-all duration-200">
                                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-700/50 rounded-t-lg">
                                    <span class="font-bold text-sm text-gray-900 dark:text-white">Notifikasi Hari Ini</span>
                                    <span class="text-xs font-semibold text-teal-600 bg-teal-50 dark:bg-teal-900/30 dark:text-teal-400 px-2.5 py-0.5 rounded-full">{{ $todayConsultationsCount }} Baru</span>
                                </div>
                                <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700">
                                    @if($todayConsultations->isEmpty())
                                        <div class="px-4 py-8 text-center text-gray-500 dark:text-gray-400 text-sm">
                                            <i class="fas fa-check-circle text-teal-500 text-3xl mb-2.5 block"></i>
                                            Tidak ada konsultasi baru hari ini.
                                        </div>
                                    @else
                                        @foreach($todayConsultations as $c)
                                            <a href="{{ route('admin.consultations') }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                                                <div class="flex items-start">
                                                    <div class="w-8 h-8 rounded-full bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center flex-shrink-0 mr-3 border border-teal-100 dark:border-teal-800">
                                                        <i class="fas fa-user text-teal-600 dark:text-teal-400 text-xs"></i>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                                                            {{ $c->user ? $c->user->name : ($c->user_data['personal_data']['name'] ?? 'Guest') }}
                                                        </p>
                                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5">
                                                            Hasil: <span class="font-semibold text-teal-600 dark:text-teal-400">{{ $c->diagnosis }}</span>
                                                        </p>
                                                        <span class="text-[10px] text-gray-400 dark:text-gray-500 mt-1 block">
                                                            <i class="far fa-clock mr-1"></i>{{ $c->created_at->diffForHumans() }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="px-4 py-2.5 border-t border-gray-100 dark:border-gray-700 text-center bg-gray-50 dark:bg-gray-700/50 rounded-b-lg">
                                    <a href="{{ route('admin.consultations') }}" class="text-xs font-bold text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300">
                                        Lihat Semua Konsultasi
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="flex items-center space-x-2 md:space-x-3 ml-2 border-l border-gray-300 pl-4 dark:border-gray-600">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-medium text-gray-900">Halo,</p>
                                <p class="text-xs text-gray-600">{{ Auth::user()->name }}</p>
                            </div>
                            <div class="relative">
                                <div class="w-9 h-9 bg-teal-600 rounded-full flex items-center justify-center shadow-md">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                            </div>
                            
                            <!-- Logout -->
                            <form method="POST" action="{{ route('auth.logout') }}" class="inline ml-2">
                                @csrf
                                <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg transition-colors text-sm font-semibold flex items-center">
                                    <i class="fas fa-sign-out-alt md:mr-1"></i>
                                    <span class="hidden md:inline">LOGOUT</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="system-alert bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="system-alert bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.system-alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Dark Mode Toggle Logic
        const themeToggleBtn = document.getElementById('dark-mode-toggle');
        const moonIcon = document.querySelector('.id-moon');
        const sunIcon = document.querySelector('.id-sun');

        function updateThemeToggleIcons() {
            if (document.documentElement.classList.contains('dark')) {
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
            } else {
                moonIcon.classList.remove('hidden');
                sunIcon.classList.add('hidden');
            }
        }

        // Initial setup
        updateThemeToggleIcons();

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
                updateThemeToggleIcons();
            });
        }

        // Notification Bell Dropdown Toggle
        const bellBtn = document.getElementById('notification-bell');
        const bellDropdown = document.getElementById('notification-dropdown');

        if (bellBtn && bellDropdown) {
            bellBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                bellDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!bellDropdown.contains(e.target) && !bellBtn.contains(e.target)) {
                    bellDropdown.classList.add('hidden');
                }
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>