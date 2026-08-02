<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pakar Deteksi DBD')</title>
    
    <!-- Tailwind CSS Customization -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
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
    
    <!-- Custom CSS -->
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #047857 100%);
        }
        
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .step-active {
            background-color: #059669;
            color: white;
        }
        
        .step-completed {
            background-color: #16a34a;
            color: white;
        }
        
        .step-inactive {
            background-color: #e5e7eb;
            color: #6b7280;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/dbd_logo.png') }}" alt="Logo" class="h-10 w-10 rounded-lg bg-white p-1 shadow-md object-contain">
                        <span class="text-white text-xl font-bold tracking-wide">Deteksi DBD</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:text-red-200 transition-colors {{ request()->routeIs('home') ? 'border-b-2 border-white' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('consultation.index') }}" class="text-white hover:text-red-200 transition-colors {{ request()->routeIs('consultation.*') ? 'border-b-2 border-white' : '' }}">
                        Konsultasi
                    </a>
                    <a href="{{ route('education.index') }}" class="text-white hover:text-red-200 transition-colors {{ request()->routeIs('education.*') ? 'border-b-2 border-white' : '' }}">
                        Edukasi
                    </a>
                    <a href="{{ route('about') }}" class="text-white hover:text-red-200 transition-colors {{ request()->routeIs('about') ? 'border-b-2 border-white' : '' }}">
                        Tentang
                    </a>
                    
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-red-200 transition-colors">
                                <i class="fas fa-tachometer-alt mr-1"></i>
                                Dashboard
                            </a>
                        @endif
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('profile.show') }}" class="text-white hover:text-red-200 transition-colors flex items-center">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            </a>
                            <form method="POST" action="{{ route('auth.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-white text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition-colors text-sm font-medium">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('auth.login') }}" class="text-white hover:text-red-200 transition-colors">
                                <i class="fas fa-sign-in-alt mr-1"></i>
                                Login
                            </a>
                            <a href="{{ route('auth.register') }}" class="bg-white text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition-colors font-medium">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-white hover:text-red-200 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden hidden bg-red-700">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-white hover:bg-red-600 rounded-md {{ request()->routeIs('home') ? 'bg-red-600' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('consultation.index') }}" class="block px-3 py-2 text-white hover:bg-red-600 rounded-md {{ request()->routeIs('consultation.*') ? 'bg-red-600' : '' }}">
                    Konsultasi
                </a>
                <a href="{{ route('education.index') }}" class="block px-3 py-2 text-white hover:bg-red-600 rounded-md {{ request()->routeIs('education.*') ? 'bg-red-600' : '' }}">
                    Edukasi
                </a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-white hover:bg-red-600 rounded-md {{ request()->routeIs('about') ? 'bg-red-600' : '' }}">
                    Tentang
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative">
        <!-- Toast Notifications Container -->
        <div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col gap-3 max-w-md w-full pointer-events-none px-4 sm:px-0">
            @if(session('success'))
                <div class="toast-item bg-white border-l-4 border-green-500 rounded-lg shadow-xl p-4 flex items-start justify-between pointer-events-auto transform translate-x-full transition-all duration-500 ease-out" role="alert">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-2 text-green-500">
                            <i class="fas fa-check-circle text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-semibold text-gray-900">Berhasil</h4>
                            <p class="text-xs text-gray-600 mt-1">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button onclick="dismissToast(this.closest('.toast-item'))" class="ml-4 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="toast-item bg-white border-l-4 border-red-500 rounded-lg shadow-xl p-4 flex items-start justify-between pointer-events-auto transform translate-x-full transition-all duration-500 ease-out" role="alert">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-red-100 rounded-full p-2 text-red-500">
                            <i class="fas fa-exclamation-circle text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-semibold text-gray-900">Kesalahan</h4>
                            <p class="text-xs text-gray-600 mt-1">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button onclick="dismissToast(this.closest('.toast-item'))" class="ml-4 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('warning'))
                <div class="toast-item bg-white border-l-4 border-yellow-500 rounded-lg shadow-xl p-4 flex items-start justify-between pointer-events-auto transform translate-x-full transition-all duration-500 ease-out" role="alert">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-full p-2 text-yellow-500">
                            <i class="fas fa-exclamation-triangle text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-semibold text-gray-900">Perhatian</h4>
                            <p class="text-xs text-gray-600 mt-1">{{ session('warning') }}</p>
                        </div>
                    </div>
                    <button onclick="dismissToast(this.closest('.toast-item'))" class="ml-4 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div class="toast-item bg-white border-l-4 border-blue-500 rounded-lg shadow-xl p-4 flex items-start justify-between pointer-events-auto transform translate-x-full transition-all duration-500 ease-out" role="alert">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-2 text-blue-500">
                            <i class="fas fa-info-circle text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-semibold text-gray-900">Informasi</h4>
                            <p class="text-xs text-gray-600 mt-1">{{ session('info') }}</p>
                        </div>
                    </div>
                    <button onclick="dismissToast(this.closest('.toast-item'))" class="ml-4 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Sistem Pakar DBD</h3>
                    <p class="text-gray-300">
                        Sistem deteksi dini Demam Berdarah Dengue menggunakan metode Forward Chaining dan Certainty Factor.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Menu</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('consultation.index') }}" class="text-gray-300 hover:text-white">Konsultasi</a></li>
                        <li><a href="{{ route('education.index') }}" class="text-gray-300 hover:text-white">Edukasi</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white">Tentang</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Disclaimer</h3>
                    <p class="text-gray-300 text-sm">
                        Sistem ini hanya alat bantu deteksi dini. Konsultasi dengan tenaga medis profesional tetap diperlukan untuk diagnosis dan pengobatan yang tepat.
                    </p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">&copy; {{ date('Y') }} Sistem Pakar Deteksi DBD. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Loading animation
        function showLoading() {
            const loadingDiv = document.createElement('div');
            loadingDiv.id = 'loading-overlay';
            loadingDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            loadingDiv.innerHTML = `
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-red-600 mx-auto mb-4"></div>
                    <p class="text-gray-700">Menganalisis gejala...</p>
                </div>
            `;
            document.body.appendChild(loadingDiv);
        }
        
        function hideLoading() {
            const loadingDiv = document.getElementById('loading-overlay');
            if (loadingDiv) {
                loadingDiv.remove();
            }
        }

        // Toast Notification System
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.toast-item');
            toasts.forEach((toast, index) => {
                // Slide in with staggered delay
                setTimeout(() => {
                    toast.classList.remove('translate-x-full');
                    toast.classList.add('translate-x-0');
                }, (index + 1) * 150);

                // Auto dismiss after 7 seconds
                setTimeout(() => {
                    dismissToast(toast);
                }, 7000 + (index * 150));
            });
        });

        function dismissToast(toast) {
            if (!toast) return;
            toast.classList.remove('translate-x-0');
            toast.classList.add('translate-x-full');
            toast.style.opacity = '0';
            setTimeout(() => {
                toast.remove();
            }, 500);
        }
    </script>
    

    {{-- ===== DBDBot Chatbot Bubble ===== --}}
    <style>
        /* Floating bubble */
        #dbd-chat-bubble {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9999;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #047857 0%, #0f172a 100%);
            box-shadow: 0 8px 32px rgba(4,120,87,.45), 0 2px 8px rgba(0,0,0,.25);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            animation: dbd-float 3s ease-in-out infinite;
            transition: transform .2s, box-shadow .2s;
        }
        #dbd-chat-bubble:hover {
            transform: scale(1.12);
            box-shadow: 0 12px 40px rgba(4,120,87,.6);
        }
        #dbd-chat-bubble .bubble-icon { font-size: 26px; color: #fff; }
        #dbd-chat-pulse {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9998;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(4,120,87,.35);
            animation: dbd-pulse 2.5s ease-out infinite;
        }
        @keyframes dbd-float {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }
        @keyframes dbd-pulse {
            0%   { transform: scale(1); opacity: .8; }
            100% { transform: scale(1.9); opacity: 0; }
        }

        /* Chat window */
        #dbd-chat-window {
            position: fixed;
            bottom: 100px;
            right: 28px;
            z-index: 9999;
            width: 370px;
            max-height: 560px;
            border-radius: 20px;
            background: #0f172a;
            box-shadow: 0 24px 64px rgba(0,0,0,.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0) translateY(40px);
            transform-origin: bottom right;
            opacity: 0;
            transition: transform .3s cubic-bezier(.34,1.56,.64,1), opacity .25s ease;
        }
        #dbd-chat-window.open {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        /* Header */
        #dbd-chat-header {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        #dbd-chat-header .avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            border: 2px solid rgba(255,255,255,.3);
        }
        #dbd-chat-header .info h4 { color:#fff; font-weight:700; font-size:14px; margin:0; }
        #dbd-chat-header .info p  { color:rgba(255,255,255,.7); font-size:11px; margin:0; }
        #dbd-chat-header .status-dot {
            width:8px; height:8px; background:#34d399;
            border-radius:50%; display:inline-block; margin-right:4px;
            animation: blink 1.4s infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }
        #dbd-close-btn {
            margin-left: auto;
            background: rgba(255,255,255,.12);
            border: none; cursor: pointer;
            color: #fff; width:30px; height:30px;
            border-radius: 50%; font-size:14px;
            display:flex; align-items:center; justify-content:center;
            transition: background .2s;
        }
        #dbd-close-btn:hover { background: rgba(255,255,255,.25); }

        /* Messages area */
        #dbd-messages {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: #0f172a;
            min-height: 0;
            max-height: 390px;
            scrollbar-width: thin;
            scrollbar-color: #047857 #1e293b;
        }
        #dbd-messages::-webkit-scrollbar { width:5px; }
        #dbd-messages::-webkit-scrollbar-track { background:#1e293b; }
        #dbd-messages::-webkit-scrollbar-thumb { background:#047857; border-radius:4px; }

        .dbd-msg {
            max-width: 82%;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 13px;
            line-height: 1.55;
            word-break: break-word;
            animation: fadeUp .25s ease;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(10px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .dbd-msg.bot {
            background: #1e293b;
            color: #e2e8f0;
            border-bottom-left-radius: 4px;
            align-self: flex-start;
            border-left: 3px solid #047857;
        }
        .dbd-msg.user {
            background: linear-gradient(135deg, #047857, #059669);
            color: #fff;
            border-bottom-right-radius: 4px;
            align-self: flex-end;
        }
        .dbd-msg.typing {
            background: #1e293b;
            color: #64748b;
            align-self: flex-start;
            font-style: italic;
            border-left: 3px solid #334155;
        }
        .dbd-typing-dots span {
            display:inline-block; width:6px; height:6px;
            background:#047857; border-radius:50%; margin:0 2px;
            animation: dot-bounce .8s infinite;
        }
        .dbd-typing-dots span:nth-child(2) { animation-delay:.15s; }
        .dbd-typing-dots span:nth-child(3) { animation-delay:.3s; }
        @keyframes dot-bounce {
            0%,80%,100% { transform:translateY(0); }
            40%          { transform:translateY(-6px); }
        }

        /* Input area */
        #dbd-chat-input-area {
            background: #1e293b;
            padding: 12px 14px;
            display: flex;
            gap: 10px;
            align-items: flex-end;
            border-top: 1px solid #334155;
        }
        #dbd-input {
            flex: 1;
            background: #0f172a;
            border: 1.5px solid #334155;
            border-radius: 12px;
            color: #e2e8f0;
            font-size: 13px;
            padding: 9px 14px;
            resize: none;
            outline: none;
            line-height: 1.5;
            transition: border-color .2s;
            font-family: inherit;
            max-height: 90px;
        }
        #dbd-input:focus { border-color: #047857; }
        #dbd-input::placeholder { color: #475569; }
        #dbd-send-btn {
            background: linear-gradient(135deg, #047857, #059669);
            border: none; cursor: pointer;
            width: 38px; height: 38px; min-width:38px;
            border-radius: 50%;
            color: #fff; font-size: 15px;
            display: flex; align-items:center; justify-content:center;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 0 4px 12px rgba(4,120,87,.4);
        }
        #dbd-send-btn:hover { transform: scale(1.1); box-shadow: 0 6px 20px rgba(4,120,87,.6); }
        #dbd-send-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; }

        @media (max-width: 480px) {
            #dbd-chat-window { right:8px; left:8px; width:auto; bottom:90px; }
            #dbd-chat-bubble, #dbd-chat-pulse { right:16px; bottom:16px; }
        }
    </style>

    {{-- Pulse ring --}}
    <div id="dbd-chat-pulse"></div>

    {{-- Floating bubble --}}
    <button id="dbd-chat-bubble" aria-label="Buka DBDBot" title="Tanya DBDBot">
        <span class="bubble-icon">🤖</span>
    </button>

    {{-- Chat window --}}
    <div id="dbd-chat-window" role="dialog" aria-label="DBDBot Chat">
        {{-- Header --}}
        <div id="dbd-chat-header">
            <div class="avatar">🩺</div>
            <div class="info">
                <h4>DBDBot</h4>
                <p><span class="status-dot"></span>Asisten Kesehatan DBD</p>
            </div>
            <button id="dbd-close-btn" aria-label="Tutup chat"><i class="fas fa-times"></i></button>
        </div>

        {{-- Messages --}}
        <div id="dbd-messages"></div>

        {{-- Input --}}
        <div id="dbd-chat-input-area">
            <textarea id="dbd-input" rows="1" placeholder="Tanya tentang DBD…" maxlength="1000"></textarea>
            <button id="dbd-send-btn" aria-label="Kirim"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script>
    (function () {
        const CSRF        = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const CHAT_URL    = '{{ route("chatbot.chat") }}';
        const CONSULT_URL = '{{ route("consultation.index") }}';

        const bubble    = document.getElementById('dbd-chat-bubble');
        const window_   = document.getElementById('dbd-chat-window');
        const messages  = document.getElementById('dbd-messages');
        const input     = document.getElementById('dbd-input');
        const sendBtn   = document.getElementById('dbd-send-btn');
        const closeBtn  = document.getElementById('dbd-close-btn');
        const pulse     = document.getElementById('dbd-chat-pulse');

        let history    = [];
        let isOpen     = false;
        let greeted    = false;

        /* ---- Toggle ---- */
        bubble.addEventListener('click', () => {
            isOpen = !isOpen;
            window_.classList.toggle('open', isOpen);
            pulse.style.display = isOpen ? 'none' : '';
            if (isOpen && !greeted) {
                greeted = true;
                addMessage('bot', '👋 Halo! Saya <strong>DBDBot</strong>, asisten kesehatan digital khusus DBD.<br>Tanya saya seputar <em>pencegahan, gejala, atau edukasi DBD</em>.<br><br>💡 Jika kamu merasa sakit, silakan <a href="'+CONSULT_URL+'" style="color:#34d399;font-weight:600;text-decoration:underline;">Mulai Konsultasi</a> untuk dianalisis sistem pakar kami.');
                setTimeout(() => input.focus(), 350);
            }
        });
        closeBtn.addEventListener('click', () => {
            isOpen = false;
            window_.classList.remove('open');
            pulse.style.display = '';
        });

        /* ---- Send ---- */
        function send() {
            const text = input.value.trim();
            if (!text) return;
            addMessage('user', escHtml(text));
            input.value = '';
            autoResize();

            // Snapshot history BEFORE adding current message (avoid duplication in payload)
            const historySnapshot = history.slice(-8);
            sendBtn.disabled = true;
            const typingId = addTyping();

            fetch(CHAT_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: text, history: historySnapshot }),
            })
            .then(r => {
                // Handle both success and error responses
                return r.json().then(data => ({ status: r.status, data }));
            })
            .then(({ status, data }) => {
                removeTyping(typingId);
                
                if (data.reply) {
                    // Success - got a reply
                    history.push({ role: 'user', text });
                    history.push({ role: 'model', text: data.reply });
                    addMessage('bot', formatReply(data.reply));
                } else if (data.error) {
                    // Error response from server
                    addMessage('bot', '⚠️ ' + escHtml(data.error));
                } else {
                    // Unexpected response format
                    addMessage('bot', '⚠️ Maaf, terjadi kesalahan. Silakan coba lagi.');
                }
            })
            .catch(err => {
                removeTyping(typingId);
                console.error('Chatbot error:', err);
                addMessage('bot', '⚠️ Gagal menghubungi layanan AI. Silakan coba lagi atau gunakan fitur <strong>Konsultasi</strong> untuk bantuan lebih lanjut.');
            })
            .finally(() => { 
                sendBtn.disabled = false; 
                input.focus(); 
            });
        }

        sendBtn.addEventListener('click', send);
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(); }
        });
        input.addEventListener('input', autoResize);

        /* ---- Helpers ---- */
        function addMessage(role, html) {
            const div = document.createElement('div');
            div.className = 'dbd-msg ' + role;
            div.innerHTML = html;
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
            return div.id = 'msg-' + Date.now();
        }

        function addTyping() {
            const id = 'typing-' + Date.now();
            const div = document.createElement('div');
            div.className = 'dbd-msg typing';
            div.id = id;
            div.innerHTML = '<span class="dbd-typing-dots"><span></span><span></span><span></span></span>';
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
            return id;
        }

        function removeTyping(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        function escHtml(str) {
            return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function formatReply(text) {
            // Bold **text**, newlines, and inject consultation link if keywords detected
            let html = escHtml(text)
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/\n/g, '<br>');

            // If AI talks about consulting doctor, inject clickable button
            if (/konsultasi|sistem pakar|mulai konsultasi/i.test(html)) {
                html += '<br><br><a href="'+CONSULT_URL+'" style="display:inline-block;margin-top:4px;background:linear-gradient(135deg,#047857,#059669);color:#fff;padding:7px 16px;border-radius:9px;font-size:12px;font-weight:600;text-decoration:none;">🩺 Mulai Konsultasi Sekarang</a>';
            }
            return html;
        }

        function autoResize() {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 90) + 'px';
        }
    })();
    </script>

    @stack('scripts')
</body>
</html>