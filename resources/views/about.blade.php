<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang MENWA YON-V - Resimen Mahasiswa AKPRIND</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Background Logo MENWA di About */
.about-page {
    background: url('/images/logo_menwa.jpg') no-repeat center center fixed;
    background-size: contain;
    opacity: 0.08;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
}
        :root {
            --menwa-emerald: #047857;
            --menwa-emerald-light: #10b981;
            --menwa-violet: #7c3aed;
            --menwa-violet-light: #a78bfa;
            --menwa-gold: #fbbf24;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top, var(--menwa-emerald) 0%, #1e293b 100%);
            color: #e2e8f0;
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(16, 185, 129, 0.2);
            border-color: var(--menwa-emerald-light);
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--menwa-emerald-light), var(--menwa-violet-light), var(--menwa-gold));
        }
        
        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            background: linear-gradient(135deg, var(--menwa-gold), #fef08a);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 3px;
        }
        h2 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--menwa-emerald-light), var(--menwa-violet-light));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--menwa-emerald-light), var(--menwa-emerald));
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            color: white;
            text-decoration: none;
            margin-bottom: 1.5rem;
            transition: all 0.4s;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }
        .btn-back:hover {
            background: linear-gradient(135deg, var(--menwa-violet-light), var(--menwa-violet));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(124, 58, 237, 0.4);
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, 
                rgba(4, 120, 87, 0.9) 0%, 
                rgba(124, 58, 237, 0.85) 100%
            );
            background-size: cover;
            background-position: center;
            border-radius: 2rem;
            margin-bottom: 2rem;
            border: 2px solid var(--menwa-gold);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shine 4s infinite;
        }
        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        .hero h1 {
            text-transform: uppercase;
            letter-spacing: 5px;
            text-shadow: 0 0 30px rgba(251, 191, 36, 0.6);
            margin-bottom: 1rem;
        }

        /* STRUKTUR KOMANDO - MENWA STYLE */
        .grid-organisasi {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .leader-box {
            grid-column: 1 / -1;
            display: flex;
            justify-content: center;
            gap: 2.5rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        .struktur-item {
            background: linear-gradient(135deg, 
                rgba(16, 185, 129, 0.15), 
                rgba(139, 92, 246, 0.15)
            );
            backdrop-filter: blur(10px);
            border: 2px solid transparent;
            border-radius: 1.5rem;
            padding: 1.5rem 1.5rem 1.5rem 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }
        .struktur-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: linear-gradient(to bottom, var(--menwa-emerald-light), var(--menwa-violet-light), var(--menwa-gold));
        }
        .struktur-item:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: var(--menwa-emerald-light);
            box-shadow: 0 25px 50px rgba(16, 185, 129, 0.3);
        }
        .leader-item {
            width: 340px;
            background: linear-gradient(135deg, 
                rgba(251, 191, 36, 0.15), 
                rgba(16, 185, 129, 0.2)
            ) !important;
            border-left: 6px solid var(--menwa-gold) !important;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .leader-item:hover {
            border-left-color: var(--menwa-emerald-light) !important;
            box-shadow: 0 30px 60px rgba(251, 191, 36, 0.4) !important;
        }
        .jabatan {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            background: linear-gradient(135deg, var(--menwa-gold), #fef08a);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        .nama {
            font-size: 1.1rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }
        .leader-item .nama {
            font-size: 1.4rem;
            font-weight: 900;
        }

        /* Statistik */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        .stat-card {
            background: linear-gradient(135deg, 
                rgba(251, 191, 36, 0.1), 
                rgba(16, 185, 129, 0.1)
            );
            padding: 2rem;
            border-radius: 1.5rem;
            border: 2px solid transparent;
            text-align: center;
            transition: all 0.4s;
            backdrop-filter: blur(10px);
        }
        .stat-card:hover {
            border-color: var(--menwa-gold);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(251, 191, 36, 0.3);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--menwa-gold), #fef08a);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Kegiatan List */
        .kegiatan-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .kegiatan-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 1rem;
            padding: 1.2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.4s;
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
        }
        .kegiatan-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--menwa-emerald-light), var(--menwa-violet-light));
        }
        .kegiatan-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .kegiatan-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--menwa-emerald-light), var(--menwa-violet-light));
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .kegiatan-nama {
            font-size: 0.95rem;
            font-weight: 600;
            color: #e2e8f0;
        }

        /* Visi Misi */
        .visi-misi {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* Footer Motto */
        .footer-motto {
            text-align: center;
            margin-top: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--menwa-emerald), var(--menwa-violet));
            border-radius: 2rem;
        }
        .footer-motto p:first-child {
            font-family: serif;
            font-weight: 900;
            letter-spacing: 4px;
            font-size: 1.8rem;
            background: linear-gradient(135deg, var(--menwa-gold), white);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        hr {
            border-color: rgba(255, 255, 255, 0.08);
            margin: 2rem 0;
        }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .hero { padding: 3rem 1rem; }
            .hero h1 { font-size: 2rem; }
            .visi-misi { grid-template-columns: 1fr; }
            .leader-box { flex-direction: column; align-items: center; gap: 1.5rem; }
            .leader-item { width: 100%; max-width: 350px; }
        }
                /* Galeri Foto */
        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .galeri-item {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            aspect-ratio: 1 / 0.8;
            cursor: pointer;
            background: rgba(255,255,255,0.05);
            transition: all 0.3s;
        }
        .galeri-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .galeri-item:hover .galeri-img {
            transform: scale(1.1);
        }
        .galeri-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            color: #fbbf24;
            font-size: 2rem;
            backdrop-filter: blur(4px);
        }
        .galeri-item:hover .galeri-overlay {
            opacity: 1;
        }
        @media (max-width: 640px) {
            .galeri-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.8rem;
            }
        }
    </style>
</head>
<body>
     <div class="about-page"></div>
    <!-- sisanya tetap seperti biasa -->
    <div class="container">
        <a href="{{ url('/') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <!-- Hero Section -->
        <div class="hero">
            <h1>MENWA YON-V</h1>
            <p class="text-yellow-300 text-xl tracking-widest uppercase">Batalyon 5 • AKPRIND University</p>
        </div>

        <!-- Sejarah & Motto -->
        <div class="card">
            <h2><i class="fas fa-history"></i> Sejarah</h2>
            <p>MENWA Batalyon-5 Universitas AKPRIND Indonesia berdiri pada tahun <strong>1974</strong>. Sebagai salah satu UKM tertua yang aktif di kampus.</p>
            <hr>
            <p><strong>Motto:</strong> <em>"Prajna Wira Dharma Cevana"</em> yang berarti <strong>"Memenuhi Kewajiban Sebagai Pejuang & Pemikir"</strong>.</p>
        </div>

        <!-- Visi & Misi -->
        <div class="visi-misi">
            <div class="card">
                <h2><i class="fas fa-eye"></i> Visi</h2>
                <p>Menjadi Resimen Mahasiswa yang profesional, disiplin, dan berkarakter dalam mendukung terciptanya mahasiswa yang cinta tanah air.</p>
            </div>
            <div class="card">
                <h2><i class="fas fa-bullseye"></i> Misi</h2>
                <ul style="margin-left: 1.5rem;">
                    <li>Membentuk kader berjiwa kepemimpinan</li>
                    <li>Meningkatkan kedisiplinan dan tanggung jawab</li>
                    <li>Mengembangkan potensi fisik dan mental</li>
                    <li>Mengabdi kepada masyarakat dan bangsa</li>
                </ul>
            </div>
        </div>

        <!-- Statistik -->
        <div class="card">
            <h2><i class="fas fa-chart-simple"></i> Statistik</h2>
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-number">1974</div>
                    <p>Tahun Berdiri</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ App\Models\User::where('role', 'anggota')->count() }}</div>
                    <p>Anggota Aktif</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ App\Models\Jadwal::count() }}</div>
                    <p>Total Jadwal</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">5</div>
                    <p>Kompi</p>
                </div>
            </div>
        </div>

        <!-- Struktur Komando -->
        <div class="card">
            <h2><i class="fas fa-sitemap"></i> Struktur Komando</h2>
            <div class="grid-organisasi">
                <!-- Leader Box - 3 Puncak -->
                <div class="leader-box" style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; margin-bottom: 2rem;">
                    <div class="struktur-item leader-item" style="width: 320px; border-left: 4px solid var(--menwa-gold);">
                        <div class="jabatan">KAMATRIK</div>
                        <div class="nama text-xl font-bold">Dr. Samuel Kristiyana, S.T., M.T.</div>
                    </div>
                    <div class="struktur-item leader-item" style="width: 320px; border-left: 4px solid var(--menwa-gold);">
                        <div class="jabatan">PEMBINA</div>
                        <div class="nama text-xl font-bold">Rr. Yuliana Rachmawati, K., S.T., M.T.</div>
                    </div>
                    <div class="struktur-item leader-item" style="width: 320px; border-left: 4px solid var(--menwa-gold);">
                        <div class="jabatan">KOMANDAN BATALYON</div>
                        <div class="nama text-xl font-bold">Muhammad Fajri Hakim</div>
                    </div>
                </div>

                @php
                    $staf = [
                        ['jabatan' => 'Kaur. Operasional', 'nama' => 'Charlie Dwiputra Beama'],
                        ['jabatan' => 'Kasub. Diklat', 'nama' => 'Marcello GianFrancois'],
                        ['jabatan' => 'Kasub. Binpers', 'nama' => 'Muhammad Afi'],
                        ['jabatan' => 'Kasub. Logben', 'nama' => 'Arnoldus Ngongo'],
                        ['jabatan' => 'Kaur Khusus', 'nama' => 'Arsfatul Majud'],
                        ['jabatan' => 'Kasub Humas', 'nama' => 'Muhammad Razan Azizi'],
                        ['jabatan' => 'Danpokma', 'nama' => 'Wiradi Arkiang Ismail'],
                        ['jabatan' => 'Kepala Provost', 'nama' => 'Taufiq Masbait'],
                        ['jabatan' => 'Wakil Provost', 'nama' => 'Bagus Setyoko'],
                        ['jabatan' => 'Anggota Provost', 'nama' => 'Emanuel Kutiom'],
                        ['jabatan' => 'Keslap', 'nama' => 'Wiradi Arkiang Ismail'],
                        ['jabatan' => 'Binjas', 'nama' => 'Muhammad Afi'],
                    ];
                @endphp

                @foreach($staf as $s)
                <div class="struktur-item">
                    <div class="jabatan">{{ $s['jabatan'] }}</div>
                    <div class="nama font-bold">{{ $s['nama'] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Kegiatan -->
        <div class="card">
            <h2><i class="fas fa-calendar-alt"></i> Kegiatan MENWA YON-V</h2>
            <div class="kegiatan-list">
                @php
                    $kegiatan = [
                        ['icon' => 'fa-graduation-cap', 'nama' => 'Pendidikan Dasar (Diksar)'],
                        ['icon' => 'fa-mountain', 'nama' => 'SAR Merapi & Penghijauan Lereng Merapi'],
                        ['icon' => 'fa-hiking', 'nama' => 'Outbound'],
                        ['icon' => 'fa-droplet', 'nama' => 'Donor Darah'],
                        ['icon' => 'fa-walking', 'nama' => 'Lomba Lintas Wisata'],
                        ['icon' => 'fa-running', 'nama' => 'Tri Lomba Juang 45 km'],
                        ['icon' => 'fa-hand-holding-heart', 'nama' => 'Bhakti Sosial (Baksos)'],
                        ['icon' => 'fa-crosshairs', 'nama' => 'Kualifikasi Mahir Menembak'],
                    ];
                @endphp

                @foreach($kegiatan as $k)
                <div class="kegiatan-item">
                    <span class="kegiatan-icon"><i class="fas {{ $k['icon'] }}"></i></span>
                    <span class="kegiatan-nama">{{ $k['nama'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
                <!-- Galeri Foto Kenangan -->
        <div class="card">
            <h2><i class="fas fa-images"></i> Galeri Kenangan</h2>
            <p class="text-gray-400 text-sm mb-6">Dokumentasi kegiatan & kebersamaan Resimen Mahasiswa Batalyon-5</p>
            
            <div class="galeri-grid">
                @for($i = 1; $i <= 13; $i++)
                <div class="galeri-item">
                    <img src="{{ asset('images/galeri/foto' . $i . '.jpg') }}" 
                         alt="Foto Kenangan MENWA {{ $i }}"
                         class="galeri-img"
                         onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                    <div class="galeri-overlay">
                        <i class="fas fa-search-plus"></i>
                    </div>
                </div>
                @endfor
            </div>
            
            <p class="text-center text-gray-500 text-xs mt-6 italic">"Kebersamaan adalah semangat 45"</p>
        </div>

        <!-- Footer Motto -->
        <div class="card footer-motto">
            <p>"Widya Castrena Dharmasiddha"</p>
            <p style="font-style: italic; font-size: 0.9rem;">"Ilmu yang diabdikan untuk kebenaran dan kesempurnaan pengabdian"</p>
            <p style="margin-top: 1rem;">"Prajna Wira Dharma Cevana"</p>
            <p style="font-style: italic; font-size: 0.9rem;">"Memenuhi Kewajiban Sebagai Pejuang & Pemikir"</p>
            <p style="font-size: 0.8rem; margin-top: 1.5rem; opacity: 0.8;">© {{ date('Y') }} MENWA Batalyon-5 • AKPRIND Indonesia</p>
        </div>
    </div>
</body>
</html>