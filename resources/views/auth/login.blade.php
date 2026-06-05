<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penggajian & Absensi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-wrapper">

    <div class="auth-card fade-in">
        <div class="auth-brand">
            <h1>PAYROLL & ABSENSI</h1>
            <p>Sistem Informasi Penggajian & Kehadiran Digital</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Contoh: budi@penggajian.com" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span style="color: var(--danger); font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                @error('password')
                    <span style="color: var(--danger); font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-muted); cursor: pointer;">
                    <input type="checkbox" name="remember" style="accent-color: var(--primary);"> Ingat Saya
                </label>
                <span style="font-size: 13px; color: var(--text-muted);">May, 2026</span>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk ke Sistem</button>
        </form>

        <div style="margin-top: 30px; text-align: center; font-size: 12px; color: var(--text-muted); border-top: 1px solid var(--border-color); padding-top: 20px;">
            <p>&copy; 2026 PT. Inovasi Teknologi Mandiri.</p>
            <p style="margin-top: 4px; font-size: 11px; color: #4b5563;">Gunakan <b>admin@penggajian.com</b> / <b>admin</b> untuk HRD</p>
            <p style="font-size: 11px; color: #4b5563;">Gunakan <b>budi@penggajian.com</b> / <b>password</b> untuk Karyawan</p>
        </div>
    </div>

</body>
</html>
