<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MENWA YON-V') }} - Login</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: url('/images/foto_menwa.jpg') no-repeat center center fixed;
            background-size: cover;

            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
        }
        body {
    background: url('/images/bersama.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Figtree', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    position: relative;
}
/* Overlay agar teks mudah dibaca */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1;
}
.login-container { position: relative; z-index: 2; }
        /* Overlay gelap tipis agar foto tidak terlalu terang */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        .login-container {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .login-card {
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(8px);
            border-radius: 28px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.5);
            padding: 2rem 1.8rem;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .logo-wrapper {
            background: rgba(255,255,255,0.2);
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            overflow: hidden; 
        }
        .logo-menwa {
            width: 100%;
            max-height: 100%;
            object-fit: cover;
            object-fit: center;
        }
        .brand-title {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .brand-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.3px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .brand-title p {
            font-size: 0.85rem;
            color: #e0e0e0;
            margin-top: 4px;
        }
        .input-field {
            border-radius: 40px;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 18px;
            width: 100%;
            transition: 0.2s;
            background: rgba(255,255,255,0.9);
            font-size: 0.95rem;
            color: #1f2937;
        }
        .input-field:focus {
            border-color: #9b6b9e;
            outline: none;
            box-shadow: 0 0 0 3px rgba(155,107,158,0.4);
            background: #ffffff;
        }
        .btn-login {
            background: #2e5c3a;
            transition: all 0.25s;
            border-radius: 40px;
            padding: 10px 24px;
            font-weight: 600;
            letter-spacing: 0.5px;
            width: 100%;
            border: none;
            color: white;
            cursor: pointer;
        }
        .btn-login:hover {
            background: #1d3e28;
            transform: translateY(-2px);
        }
        .forgot-link {
            color: #d1d5db;
            font-weight: 500;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .forgot-link:hover {
            color: #c084fc;
            text-decoration: underline;
        }
        .checkbox-custom {
            accent-color: #9b6b9e;
            width: 16px;
            height: 16px;
            margin-right: 6px;
        }
        .footer-text {
            text-align: center;
            color: #e0e0e0;
            font-size: 0.7rem;
            margin-top: 1.2rem;
            opacity: 0.9;
            text-shadow: 0 1px 2px rgba(0,0,0,0.4);
        }
        .form-group { margin-bottom: 1rem; }
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.2rem;
        }
        .remember-wrapper {
            display: flex;
            align-items: center;
            color: #e5e7eb;
        }
        .remember-wrapper span {
            font-size: 0.85rem;
        }
        label {
            color: #f3f4f6;
            font-weight: 500;
        }
        /* Pesan error */
        .text-red-500 { color: #f87171; }
        .bg-red-100 { background: rgba(254, 202, 202, 0.9); border-left-color: #ef4444; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-wrapper">
    @if(file_exists(public_path('images/logo_menwa.png')))
        <img src="{{ asset('images/logo_menwa.png') }}" alt="Logo MENWA" class="logo-menwa">
    @elseif(file_exists(public_path('images/logo_menwa.jpg')))
        <img src="{{ asset('images/logo_menwa.jpg') }}" alt="Logo MENWA" class="logo-menwa">
    @else
        <div class="bg-purple-600 rounded-full w-full h-full flex items-center justify-center">
            <span class="text-white text-3xl font-bold">M</span>
        </div>
    @endif
    </div>
            <div class="brand-title">
                <h1>Login YON-V</h1>
                <p>AKPRIND UNIVERSITY</p>
            </div>

            <x-auth-session-status class="mb-3" :status="session('status')" style="color: #bbf7d0;" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input id="email" class="input-field" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-xs" />
                </div>

                <div class="form-group">
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input id="password" class="input-field" type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-xs" />
                </div>

                <div class="flex-between">
                    <label class="remember-wrapper">
                        <input type="checkbox" name="remember" class="checkbox-custom">
                        <span>Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    LOGIN
                </button>
            </form>
        </div>
        <div class="footer-text">
            &copy; MENWA Batalyon-5 AKPRIND University
        </div>
    </div>
</body>
</html>