<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1739">
    <title>Login Portal — BKK Jawa Tengah</title>
    @vite(['resources/css/app.css'])
</head>
<body class="login-body portal-login-body {{ $companyIdentity['background_url'] ? 'has-configured-background' : '' }}" @if ($companyIdentity['background_url']) style="--login-background: url('{{ $companyIdentity['background_url'] }}')" @endif>
    <main class="login-card portal-login-card">
        <x-company-brand class="login-brand" :identity="$companyIdentity" :logo-url="$companyIdentity['login_logo_url']" subtitle="PORTAL APLIKASI" />
        <h1>Selamat datang</h1>
        <p>Masuk menggunakan akun pegawai untuk mengakses aplikasi internal.</p>
        <form method="POST" action="{{ route('portal.login.store') }}">
            @csrf
            <label for="id_pegawai">ID Pegawai
                <input id="id_pegawai" name="id_pegawai" value="{{ old('id_pegawai') }}" autocomplete="username" required autofocus>
            </label>
            <label for="password">Password
                <input id="password" type="password" name="password" minlength="6" autocomplete="current-password" required>
            </label>
            @if ($errors->any())
                <div class="field-error" role="alert">{{ $errors->first() }}</div>
            @endif
            <button class="primary-button" type="submit">Masuk ke portal</button>
        </form>
        <p class="login-security-note">Kredensial Anda diverifikasi langsung melalui layanan SSO BKK Jawa Tengah.</p>
    </main>
</body>
</html>
