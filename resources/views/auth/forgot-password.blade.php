<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Kata Sandi - MENWA YON-V</title>

    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gold: #fbbf24;
            --army-dark: #051f12;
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
        .forgot-card {
            position: relative;
            z-index: 10;
            max-width: 480px;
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
        .btn-reset {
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
            text-transform: uppercase;
        }
        .btn-reset:hover {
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
        .link-back {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
        }
        .link-back:hover {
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
        .forgot-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
        }
        .subtitle {
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #9ca3af;
            line-height: 1.6;
        }
        .motto {
            font-size: 0.7rem;
            font-style: italic;
            color: #9ca3af;
            letter-spacing: 0.2em;
            margin-bottom: 2rem;
        }
        .success-text {
            color: #4ade80;
            font-weight: 600;
            background: rgba(74, 222, 128, 0.1);
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border-left: 4px solid #4ade80;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="forgot-card p-8 md:p-12">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 mb-4">
                <i class="fas fa-key text-2xl text-yellow-500"></i>
            </div>
            <h2 class="forgot-title text-white uppercase tracking-wider">Lupa Kata Sandi</h2>
            <p class="subtitle">
                Tidak masalah. Sekarang kamu masukan alamat email, dan admin akan mengirimkan tautan untuk mereset kata sandi okeyy
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="success-text text-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label class="label" for="email">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-field" placeholder="contoh: email@menwa.id" required autofocus>
                @error('email')
                    <p class="error-text"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-reset">
                <i class="fas fa-envelope mr-2"></i> Kirim Tautan Reset
            </button>

            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="link-back">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Halaman Masuk
                </a>
            </div>
        </form>

        <div class="text-center mt-10 pt-4">
            <p class="text-gray-500 text-xs italic tracking-[0.2em] opacity-80">
                "Widya Castrena Dharmasiddha"
            </p>
        </div>
    </div>
</body>
</html>