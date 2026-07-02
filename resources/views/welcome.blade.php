<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MENWA YON-V - AKPRIND Digital System</title>

    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-gold: #fbbf24;
            --army-dark: #051f12;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: url('/images/bersama.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #e2e8f0;
            overflow-x: hidden;
            position: relative;
        }

        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(5, 31, 18, 0.75);
            z-index: 0;
        }

        nav, main {
            position: relative;
            z-index: 10;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.05;
            pointer-events: none;
            z-index: 15;
        }

        .nav-glass {
            background: rgba(5, 31, 18, 0.6);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            z-index: 100;
        }

        .bento-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            z-index: 5;
        }

        .bento-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary-gold);
            transform: scale(1.02);
        }

        .text-gradient {
            background: linear-gradient(to bottom right, #fff 30%, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .outline-text {
            -webkit-text-stroke: 1px rgba(251, 191, 36, 0.15);
            color: transparent;
            font-size: clamp(5rem, 15vw, 10rem);
            position: absolute;
            z-index: -1;
            font-weight: 900;
            top: -20px;
        }

        .btn-nav-login {
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s;
        }

        .btn-nav-login:hover {
            background: white;
            color: black;
        }

        .logo-menwa-nav {
            width: 32px;
            height: auto;
        }
    </style>
</head>
<body class="antialiased">

        <nav class="nav-glass sticky top-0 z-[100] px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <i class="fas fa-shield-halved text-yellow-500 text-2xl"></i>
                <span class="font-bold tracking-tighter text-xl">YON-V</span>
            </div>
            
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-yellow-500 text-black text-sm font-bold rounded-xl hover:bg-yellow-400 transition">
                        DASHBOARD
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-login px-5 py-2 rounded-xl text-sm font-semibold transition">
                        MASUK
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-yellow-500 text-black text-sm font-bold rounded-xl hover:bg-yellow-400 transition shadow-lg shadow-yellow-500/20">
                            DAFTAR
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 pt-16 pb-12 relative z-10">
        
        <div class="flex flex-col items-center text-center mb-24 relative">
            <span class="outline-text opacity-20">BATALYON-V</span>
            
            <div class="mb-6" data-aos="zoom-in">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-yellow-500/10 border border-yellow-500/20 text-yellow-500 text-xs font-bold tracking-widest uppercase">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                    </span>
                    Pusat Komando Digital
                </div>
            </div>

            <h1 class="text-6xl md:text-8xl font-black mb-4 tracking-tighter text-gradient uppercase" data-aos="fade-up">
                Sistem Informasi
            </h1>
            <h2 class="text-4xl md:text-6xl font-black text-yellow-500 italic tracking-tighter uppercase" data-aos="fade-up" data-aos-delay="100">
                Resimen Mahasiswa
            </h2>
            <p class="text-2xl md:text-3xl font-bold text-white mt-6 tracking-wide uppercase" data-aos="fade-up" data-aos-delay="150">
                UNIVERSITAS AKPRIND INDONESIA
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-20">
            <!-- Sesudah (ukuran normal) -->
            <a href="{{ route('anggota.index') }}" class="bento-item rounded-[2rem] p-10 flex flex-col items-center justify-center text-center block transition hover:scale-[1.02]" data-aos="fade-right">
                <div class="w-16 h-16 mb-6 rounded-2xl bg-yellow-500/10 flex items-center justify-center border border-yellow-500/20">
                    <i class="fas fa-users-viewfinder text-yellow-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 uppercase tracking-tight">Personel Batalyon</h3>
                <div class="flex justify-center">
                    <span class="px-6 py-3 bg-white/5 rounded-2xl text-lg font-bold text-yellow-500 border border-white/5">
                        <i class="fas fa-id-card-clip mr-2"></i> {{ App\Models\User::where('role', 'anggota')->count() }} Anggota Terdaftar
                    </span>
                </div>
            </a>

            <a href="{{ route('jadwal.index') }}" class="bento-item rounded-[2rem] p-10 flex flex-col items-center justify-center text-center block transition hover:scale-[1.02]" data-aos="fade-left">
                <div class="w-16 h-16 mb-6 rounded-2xl bg-yellow-500/10 flex items-center justify-center border border-yellow-500/20">
                    <i class="fas fa-calendar-days text-yellow-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 uppercase tracking-tight">Jadwal Operasi</h3>
                <span class="px-4 py-2 bg-white/5 rounded-xl text-yellow-500 font-semibold border border-white/5">
                    {{ App\Models\Jadwal::where('tanggal', '>=', now())->count() }} Mendatang
                </span>
            </a>

            <a href="{{ route('absensi.index') }}" class="bento-item rounded-[2rem] p-10 flex flex-col items-center justify-center text-center block transition hover:scale-[1.02]" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 mb-6 rounded-2xl bg-yellow-500/10 flex items-center justify-center border border-yellow-500/20">
                    <i class="fas fa-fingerprint text-yellow-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 uppercase tracking-tight">Presensi Digital</h3>
                <span class="px-4 py-2 bg-white/5 rounded-xl text-yellow-500 font-semibold border border-white/5">
                    {{ App\Models\Absensi::count() }} Catatan
                </span>
            </a>
        </div>
        
        <div class="py-16 border-y border-white/10">
            <div class="flex flex-col md:flex-row gap-8">
                
                <!-- KIRI: Personil + Jadwal -->
                <div class="flex-1 space-y-6">
                    <div class="flex items-center gap-6 p-5 rounded-2xl bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-16 h-16 rounded-2xl bg-yellow-500/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-users text-2xl text-yellow-500"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">{{ App\Models\User::where('role', 'anggota')->count() }}</div>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Personil Aktif</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 p-5 rounded-2xl bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-16 h-16 rounded-2xl bg-yellow-500/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-calendar-alt text-2xl text-yellow-500"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">{{ App\Models\Jadwal::count() }}</div>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Total Jadwal</p>
                        </div>
                    </div>
                </div>

                <!-- KANAN: Pengumuman + Absensi -->
                <div class="flex-1 space-y-6">
                    <div class="flex items-center gap-6 p-5 rounded-2xl bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-16 h-16 rounded-2xl bg-yellow-500/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-bullhorn text-2xl text-yellow-500"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">{{ App\Models\Pengumuman::count() }}</div>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Pengumuman</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 p-5 rounded-2xl bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-16 h-16 rounded-2xl bg-yellow-500/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-fingerprint text-2xl text-yellow-500"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">{{ App\Models\Absensi::count() }}</div>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Total Absensi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<footer class="relative mt-20">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-md border-t border-white/5 z-0"></div>
    <div class="container mx-auto px-6 py-16 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-start">
            
            <div class="md:col-span-5 flex flex-col items-center md:items-start text-center md:text-left">
                <div class="mb-6">
                    <h4 class="font-black text-white tracking-[0.2em] text-xl uppercase">MENWA YON-V</h4>
                </div>
                <p class="text-gray-200 text-lg italic leading-relaxed max-w-sm mb-4">
                    "Widya Castrena Dharmasiddha"
                </p>
                <p class="text-gray-300 text-sm font-bold italic leading-relaxed max-w-md">
                    Resimen Mahasiswa (MENWA) Batalyon-5 merupakan salah satu UKM pertama Universitas AKPRIND Indonesia yang berdiri pada 1974.
                </p>
            </div>

           <div class="md:col-span-4">
    <h4 class="text-white text-xs font-black uppercase tracking-[0.4em] mb-8 text-center md:text-left">Markas Komando</h4>
    <div class="space-y-4">
        <!-- Email -->
        <a href="mailto:menwa@akprind.ac.id" class="flex items-center gap-3 text-gray-400 hover:text-yellow-400 transition-all group">
            <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-yellow-500/10 border border-white/10 group-hover:border-yellow-500/50">
                <i class="fas fa-envelope text-xs text-yellow-500/70"></i>
            </span>
            <span class="text-sm font-medium">menwa@akprind.ac.id</span>
        </a>
        
        <!-- Telepon (bisa diklik) -->
        <a href="tel:+6285212345678" class="flex items-center gap-3 text-gray-400 hover:text-yellow-400 transition-all group">
            <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-yellow-500/10 border border-white/10 group-hover:border-yellow-500/50">
                <i class="fas fa-phone text-xs text-yellow-500/70"></i>
            </span>
            <span class="text-sm font-medium">+62 852-1234-5678</span>
        </a>
        
        <!-- Alamat (bisa diklik ke Google Maps) -->
        <a href="https://maps.google.com/?q=Kampus+1+AKPRIND+Yogyakarta" target="_blank" class="flex items-center gap-3 text-gray-400 hover:text-yellow-400 transition-all group">
            <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-yellow-500/10 border border-white/10 group-hover:border-yellow-500/50">
                <i class="fas fa-location-dot text-xs text-yellow-500/70"></i>
            </span>
            <span class="text-sm font-medium">Kampus 1 AKPRIND, Yogyakarta</span>
        </a>
    </div>
</div>
            <div class="md:col-span-3">
                <h4 class="text-white text-xs font-black uppercase tracking-[0.4em] mb-8 text-center md:text-left">Media Sosial</h4>
                <div class="flex flex-col gap-3">
                    <a href="https://www.instagram.com/menwa_batalyon5" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 hover:text-yellow-500 hover:border-yellow-500/50 transition-all text-xs font-bold group">
                        <i class="fab fa-instagram text-lg"></i>
                        <span>INSTAGRAM</span>
                    </a>
                    <a href="https://www.facebook.com/people/SATMENWA-IST-AKPRIND-YK/100079758552348/" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 hover:text-yellow-500 hover:border-yellow-500/50 transition-all text-xs font-bold group">
                        <i class="fab fa-facebook text-lg"></i>
                        <span>FACEBOOK</span>
                    </a>
                    <a href="https://youtube.com/@menwayon-5istakprind252" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 hover:text-yellow-500 hover:border-yellow-500/50 transition-all text-xs font-bold group">
                        <i class="fab fa-youtube text-lg"></i>
                        <span>YOUTUBE</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-20 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex gap-8 text-[10px] font-black uppercase tracking-widest text-gray-500">
                <a href="{{ route('about') }}" class="hover:text-yellow-500 transition">About Us</a>
                <a href="#" class="hover:text-yellow-500 transition">Privacy Policy</a>
                <a href="#" class="hover:text-yellow-500 transition">Terms of Service</a>
            </div>

            <p class="text-gray-600 text-[10px] uppercase tracking-[0.3em] font-bold">
                © {{ date('Y') }} MENWA Batalyon-5 • AKPRIND Indonesia
            </p>
        </div>
    </div>
</footer>
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>

    <!-- Tombol Scroll to Top -->
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})" class="fixed bottom-6 right-6 w-10 h-10 rounded-full bg-yellow-500 text-black flex items-center justify-center shadow-lg hover:bg-yellow-400 transition z-50">
        <i class="fas fa-arrow-up text-sm"></i>
    </button>

</body>
</html>