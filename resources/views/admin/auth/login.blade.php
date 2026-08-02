<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Sistem Pakar DBD</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0f172a;
            overflow: hidden;
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, #0f172a 0%, #1e1030 50%, #0f172a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        .left-panel::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(220,38,38,.15) 0%, transparent 70%);
            top: -100px;
            left: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,.1) 0%, transparent 70%);
            bottom: -80px;
            right: -80px;
        }

        .left-content { position: relative; z-index: 1; text-align: center; max-width: 420px; }

        .hero-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, rgba(220,38,38,.2), rgba(153,27,27,.3));
            border: 2px solid rgba(220,38,38,.3);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            margin: 0 auto 32px;
            backdrop-filter: blur(10px);
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .left-content h1 {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 16px;
        }
        .left-content h1 span { color: #f87171; }
        .left-content p { font-size: 15px; color: #94a3b8; line-height: 1.7; margin-bottom: 40px; }

        .features { display: flex; flex-direction: column; gap: 14px; text-align: left; }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }
        .feature-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .feature-icon.red { background: rgba(220,38,38,.2); }
        .feature-icon.blue { background: rgba(59,130,246,.2); }
        .feature-icon.green { background: rgba(16,185,129,.2); }
        .feature-text p { font-size: 13.5px; font-weight: 600; color: #e2e8f0; }
        .feature-text span { font-size: 12px; color: #64748b; }

        /* RIGHT PANEL */
        .right-panel {
            width: 480px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            flex-shrink: 0;
        }

        .login-form-wrap { width: 100%; max-width: 380px; }

        .form-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 36px; }
        .form-brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .form-brand h2 { font-size: 16px; font-weight: 700; color: #0f172a; line-height: 1.2; }
        .form-brand span { font-size: 11px; color: #64748b; }

        .form-title h2 { font-size: 24px; font-weight: 800; color: #0f172a; }
        .form-title p { font-size: 14px; color: #64748b; margin-top: 6px; margin-bottom: 28px; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 15px; }
        .form-group input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #111827;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220,38,38,.1);
        }
        .pass-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 14px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 13px;
        }
        .remember { display: flex; align-items: center; gap: 8px; color: #374151; cursor: pointer; }
        .remember input[type=checkbox] { accent-color: #dc2626; width: 15px; height: 15px; cursor: pointer; }
        .forgot { color: #dc2626; font-weight: 500; text-decoration: none; }
        .forgot:hover { text-decoration: underline; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-login:hover { background: linear-gradient(135deg, #b91c1c, #991b1b); transform: translateY(-1px); box-shadow: 0 8px 20px rgba(220,38,38,.3); }
        .btn-login:active { transform: translateY(0); }

        .divider { display: flex; align-items: center; gap: 12px; margin: 22px 0; color: #9ca3af; font-size: 13px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e5e7eb; }

        .register-link { text-align: center; font-size: 13.5px; color: #64748b; }
        .register-link a { color: #dc2626; font-weight: 600; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #16a34a;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }
    </style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="left-panel">
    <div class="left-content">
        <div class="hero-icon">🦟</div>
        <h1>Sistem Pakar<br><span>Deteksi Penyakit DBD</span></h1>
        <p>Platform manajemen berbasis kecerdasan buatan menggunakan metode Rule-Based dan Certainty Factor untuk deteksi dini Demam Berdarah Dengue.</p>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon red"><i class="fas fa-code-branch" style="color:#f87171;"></i></div>
                <div class="feature-text">
                    <p>Rule-Based Expert System</p>
                    <span>Logika IF-THEN berbasis aturan pakar medis</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon blue"><i class="fas fa-percent" style="color:#60a5fa;"></i></div>
                <div class="feature-text">
                    <p>Certainty Factor (CF)</p>
                    <span>Pengukuran tingkat keyakinan diagnosis</span>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon green"><i class="fas fa-chart-line" style="color:#34d399;"></i></div>
                <div class="feature-text">
                    <p>Statistik & Laporan Real-time</p>
                    <span>Monitoring konsultasi dan hasil diagnosa</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">
    <div class="login-form-wrap">
        <div class="form-brand">
            <div class="form-brand-icon">🦟</div>
            <div>
                <h2>Sistem Pakar DBD</h2>
                <span>Admin Panel</span>
            </div>
        </div>

        <div class="form-title">
            <h2>Selamat Datang 👋</h2>
            <p>Masuk ke panel administrasi sistem</p>
        </div>

        @if(session('error'))
            <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus>
                </div>
                @error('email')<p style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <button type="button" class="pass-toggle" onclick="togglePassword('password', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')<p style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                <a href="#" class="forgot">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login" id="login-btn">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
            </button>
        </form>

        <div class="divider">atau</div>

        <div class="register-link">
            Belum punya akun admin? <a href="{{ route('admin.register') }}">Daftar Sekarang</a>
        </div>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

document.querySelector('form').addEventListener('submit', function() {
    const btn = document.getElementById('login-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
    btn.disabled = true;
});
</script>
</body>
</html>
