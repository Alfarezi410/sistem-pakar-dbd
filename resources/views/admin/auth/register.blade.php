<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin — Sistem Pakar DBD</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(145deg, #0f172a 0%, #1a0a2e 50%, #0f1f3d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        /* BG particles */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .register-container {
            background: #fff;
            border-radius: 20px;
            width: 100%;
            max-width: 820px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(0,0,0,.5);
            position: relative;
            z-index: 1;
        }

        /* TOP BANNER */
        .reg-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e1030 60%, #dc2626 100%);
            padding: 32px 40px;
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        .reg-banner::after {
            content: '🦟';
            position: absolute;
            right: 40px;
            font-size: 80px;
            opacity: .12;
        }
        .reg-banner-icon {
            width: 52px; height: 52px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px;
        }
        .reg-banner h1 { font-size: 22px; font-weight: 800; color: #fff; }
        .reg-banner p { font-size: 13px; color: #94a3b8; margin-top: 4px; }

        /* STEPS */
        .steps-bar {
            display: flex;
            align-items: center;
            padding: 20px 40px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            gap: 8px;
        }
        .step { display: flex; align-items: center; gap: 8px; }
        .step-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700;
            background: #e2e8f0; color: #64748b;
            transition: all .3s;
        }
        .step.active .step-num { background: #dc2626; color: #fff; }
        .step.done .step-num { background: #10b981; color: #fff; }
        .step-label { font-size: 12px; font-weight: 600; color: #64748b; }
        .step.active .step-label { color: #dc2626; }
        .step-line { flex: 1; height: 2px; background: #e2e8f0; }

        /* FORM BODY */
        .reg-body { padding: 36px 40px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-grid .full { grid-column: 1 / -1; }

        .form-group { display: flex; flex-direction: column; gap: 7px; }
        .form-group label { font-size: 13px; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 6px; }
        .form-group label .req { color: #dc2626; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #111827;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
            background: #fff;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220,38,38,.1);
        }
        .form-group input.error { border-color: #ef4444; }
        .form-group .err-msg { font-size: 12px; color: #ef4444; }
        .pass-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #9ca3af; cursor: pointer; }

        /* Password strength */
        .pass-strength { margin-top: 8px; }
        .strength-bar { height: 4px; border-radius: 2px; background: #e5e7eb; overflow: hidden; }
        .strength-fill { height: 100%; border-radius: 2px; width: 0; transition: width .4s, background .4s; }
        .strength-label { font-size: 11px; color: #64748b; margin-top: 4px; }

        /* Role select */
        .role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 4px; }
        .role-card {
            padding: 12px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            cursor: pointer;
            transition: all .2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .role-card:hover { border-color: #dc2626; background: #fef2f2; }
        .role-card input[type=radio] { accent-color: #dc2626; }
        .role-card-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; }
        .role-card p { font-size: 13px; font-weight: 600; color: #374151; }
        .role-card span { font-size: 11px; color: #6b7280; }

        /* TERMS */
        .terms-check { display: flex; gap: 10px; align-items: flex-start; margin: 24px 0; }
        .terms-check input { accent-color: #dc2626; width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; cursor: pointer; }
        .terms-check label { font-size: 13px; color: #374151; cursor: pointer; }
        .terms-check a { color: #dc2626; text-decoration: none; font-weight: 500; }

        /* ACTIONS */
        .reg-actions { display: flex; justify-content: space-between; align-items: center; }
        .btn-reg {
            padding: 12px 28px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all .2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-reg:hover { box-shadow: 0 8px 20px rgba(220,38,38,.3); transform: translateY(-1px); }
        .btn-back {
            padding: 12px 20px;
            background: transparent;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            color: #64748b;
            transition: all .2s;
            text-decoration: none;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-back:hover { border-color: #dc2626; color: #dc2626; }

        .login-link { text-align: center; font-size: 13px; color: #64748b; margin-top: 24px; }
        .login-link a { color: #dc2626; font-weight: 600; text-decoration: none; }

        /* Alert */
        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px; color: #dc2626;
            display: flex; align-items: center; gap: 8px;
        }

        @media (max-width: 640px) {
            .reg-body { padding: 24px 20px; }
            .reg-banner { padding: 24px 20px; }
            .steps-bar { padding: 16px 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .role-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="register-container">

    <!-- BANNER -->
    <div class="reg-banner">
        <div class="reg-banner-icon">🦟</div>
        <div>
            <h1>Buat Akun Admin</h1>
            <p>Sistem Pakar Deteksi Penyakit Demam Berdarah Dengue</p>
        </div>
    </div>

    <!-- STEPS BAR -->
    <div class="steps-bar">
        <div class="step active" id="step1-indicator">
            <div class="step-num">1</div>
            <div class="step-label">Informasi Akun</div>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step2-indicator">
            <div class="step-num">2</div>
            <div class="step-label">Keamanan</div>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step3-indicator">
            <div class="step-num">3</div>
            <div class="step-label">Konfirmasi</div>
        </div>
    </div>

    <!-- FORM BODY -->
    <div class="reg-body">

        @if($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.register.post') }}" id="register-form">
            @csrf

            <div class="form-grid">
                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label>Nama Lengkap <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="name" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                    </div>
                    @error('name')<p class="err-msg">{{ $message }}</p>@enderror
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label>Username <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-at input-icon"></i>
                        <input type="text" name="username" placeholder="username_admin" value="{{ old('username') }}" required>
                    </div>
                    @error('username')<p class="err-msg">{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>Alamat Email <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" placeholder="admin@example.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email')<p class="err-msg">{{ $message }}</p>@enderror
                </div>

                <!-- No HP -->
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <div class="input-wrap">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" name="phone" placeholder="+62 812 xxxx xxxx" value="{{ old('phone') }}">
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label>Password <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" id="password" placeholder="Min. 8 karakter" required oninput="checkStrength(this.value)">
                        <button type="button" class="pass-toggle" onclick="togglePass('password',this)"><i class="fas fa-eye"></i></button>
                    </div>
                    <div class="pass-strength">
                        <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                        <div class="strength-label" id="strength-label">Masukkan password</div>
                    </div>
                    @error('password')<p class="err-msg">{{ $message }}</p>@enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label>Konfirmasi Password <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required>
                        <button type="button" class="pass-toggle" onclick="togglePass('password_confirmation',this)"><i class="fas fa-eye"></i></button>
                    </div>
                </div>

                <!-- Role -->
                <div class="form-group full">
                    <label>Role / Jabatan <span class="req">*</span></label>
                    <div class="role-grid">
                        <label class="role-card">
                            <input type="radio" name="role" value="super_admin" {{ old('role') == 'super_admin' ? 'checked' : '' }}>
                            <div class="role-card-icon" style="background:#fef2f2;"><i class="fas fa-crown" style="color:#dc2626;"></i></div>
                            <div>
                                <p>Super Admin</p>
                                <span>Akses penuh ke semua fitur</span>
                            </div>
                        </label>
                        <label class="role-card">
                            <input type="radio" name="role" value="admin" {{ old('role') == 'admin' ? 'checked' : 'checked' }}>
                            <div class="role-card-icon" style="background:#eff6ff;"><i class="fas fa-user-shield" style="color:#3b82f6;"></i></div>
                            <div>
                                <p>Admin</p>
                                <span>Akses manajemen data</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Terms -->
            <div class="terms-check">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">
                    Saya menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> sistem ini, serta menyatakan bahwa data yang saya isi adalah benar.
                </label>
            </div>

            <!-- ACTIONS -->
            <div class="reg-actions">
                <a href="{{ route('admin.login') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali Login
                </a>
                <button type="submit" class="btn-reg" id="reg-btn">
                    <i class="fas fa-user-plus"></i> Buat Akun Admin
                </button>
            </div>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('admin.login') }}">Masuk sekarang</a>
        </div>
    </div>
</div>

<script>
function togglePass(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

function checkStrength(val) {
    const fill = document.getElementById('strength-fill');
    const label = document.getElementById('strength-label');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { w: '0%', c: '#e5e7eb', t: 'Masukkan password' },
        { w: '25%', c: '#ef4444', t: 'Lemah' },
        { w: '50%', c: '#f59e0b', t: 'Cukup' },
        { w: '75%', c: '#3b82f6', t: 'Kuat' },
        { w: '100%', c: '#10b981', t: 'Sangat Kuat' },
    ];
    const l = val.length === 0 ? 0 : Math.min(score + 1, 4);
    fill.style.width = levels[l].w;
    fill.style.background = levels[l].c;
    label.textContent = levels[l].t;
    label.style.color = levels[l].c;
}

document.getElementById('register-form').addEventListener('submit', function() {
    const btn = document.getElementById('reg-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat akun...';
    btn.disabled = true;
});
</script>
</body>
</html>
