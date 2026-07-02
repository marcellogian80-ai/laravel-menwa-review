<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Anggota - MENWA YON-V</title>

    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gold: #fbbf24;
            --army-dark: #051f12;
            --army-light: #0a2f1f;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: url('/images/bersama.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 1rem;
        }
        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(5, 31, 18, 0.85);
            z-index: 0;
        }
        .register-card {
            position: relative;
            z-index: 10;
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 2rem;
            box-shadow: 0 25px 45px rgba(0,0,0,0.3);
        }
        .input-field {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 1rem 1.2rem;
            color: white;
            transition: all 0.3s;
            width: 100%;
        }
        .input-field:focus {
            outline: none;
            border-color: var(--gold);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2);
        }
        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }
        .btn-register {
            background: linear-gradient(135deg, var(--gold), #f59e0b);
            color: #051f12;
            font-weight: 800;
            padding: 1rem;
            border-radius: 1rem;
            transition: all 0.3s;
            border: none;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
            letter-spacing: 1px;
            margin-top: 1rem;
            text-transform: uppercase;
        }
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3);
        }
        .label {
            color: #d1d5db;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.8rem;
            display: block;
        }
        .link-login {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
        }
        .link-login:hover {
            text-decoration: underline;
        }
        .error-text {
            color: #f87171;
            font-size: 0.7rem;
            margin-top: 0.4rem;
        }
        .form-group {
            margin-bottom: 2rem;
        }
        .register-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
        }
        .subtitle {
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .motto {
            font-size: 0.7rem;
            font-style: italic;
            color: #9ca3af;
            letter-spacing: 0.2em;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="register-card p-8 md:p-12">
        <div class="text-center mb-8">
            <h2 class="register-title text-white uppercase tracking-wider">DAFTAR ANGGOTA</h2>
            <p class="subtitle text-gray-400">Bergabunglah dengan Resimen Mahasiswa Batalyon-5</p>
            <p class="motto">"Widya Castrena Dharmasiddha"</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="label" for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="input-field" placeholder="Contoh: Marcello Gian Rato" required autofocus autocomplete="name">
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="email">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-field" placeholder="email@akprind.ac.id" required autocomplete="username">
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" class="input-field" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input-field" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                @error('password_confirmation')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-register">
                DAFTAR SEKARANG
            </button>

            <div class="text-center mt-8">
                <p class="text-gray-400 text-sm">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="link-login ml-1">Masuk di sini</a>
                </p>
            </div>
        </form>
    </div>

    @if ($errors->any() && !$errors->has('name') && !$errors->has('email') && !$errors->has('password') && !$errors->has('password_confirmation'))
        <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-red-500/90 backdrop-blur text-white px-8 py-3 rounded-2xl text-sm z-50 shadow-2xl">
            <i class="fas fa-exclamation-triangle mr-2"></i> Terjadi kesalahan sistem, periksa kembali data Anda.
        </div>
    @endif
</body>
</html>