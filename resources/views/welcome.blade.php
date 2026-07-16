<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Magang & PKL Mahasiswa BPS</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Vite / Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tema Bersih / Institusi Pemerintah (BPS) -->
    <style>
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%); /* Latar belakang biru BPS lembut */
            background-attachment: fixed;
            color: #1e293b; /* Teks gelap/Slate */
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            position: relative;
        }
        
        /* Dekorasi Bayangan Bening di Latar Belakang (Soft Glow) */
        .glow-blue {
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.08) 0%, rgba(255,255,255,0) 70%);
            top: -150px;
            left: -150px;
            z-index: -2;
            border-radius: 50%;
        }
        .glow-orange {
            position: fixed;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.06) 0%, rgba(255,255,255,0) 70%);
            bottom: -200px;
            right: -200px;
            z-index: -2;
            border-radius: 50%;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .gradient-text-blue {
            background: linear-gradient(135deg, #0284c7, #1e3a8a); /* Biru BPS */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-text-orange {
            background: linear-gradient(135deg, #f97316, #ea580c); /* Oranye BPS */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .bg-pattern {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image: radial-gradient(#cbd5e1 1.5px, transparent 1.5px);
            background-size: 32px 32px;
            opacity: 0.4;
        }
        
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: white; font-weight: 700; border-radius: 8px;
            padding: 12px 28px; text-decoration: none; cursor: pointer;
            box-shadow: 0 4px 14px 0 rgba(2, 132, 199, 0.39);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #f97316, #ea580c); /* Berubah Oranye BPS saat disentuh */
            transform: translateY(-2px); box-shadow: 0 6px 20px rgba(249, 115, 22, 0.5);
        }
        
        .btn-secondary {
            display: inline-flex; align-items: center; justify-content: center;
            background: white; border: 1px solid #e2e8f0;
            color: #475569; font-weight: 600; border-radius: 8px;
            padding: 12px 28px; text-decoration: none; cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #fff7ed; border-color: #f97316;
            color: #ea580c; /* Teks berubah Oranye BPS saat disentuh */
        }
        
        /* Animasi Melayang (Floating) yang lebih dinamis */
        @keyframes floating {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .hero-img-container {
            position: relative; 
            border-radius: 16px; 
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            border: 6px solid white;
            animation: floating 6s ease-in-out infinite; /* Animasi melayang tanpa henti */
        }
        
        .badge {
            display: inline-flex; align-items: center; gap: 8px; 
            background: #fff7ed; padding: 8px 16px; 
            border-radius: 999px; margin-bottom: 24px; 
            border: 1px solid #fed7aa;
            box-shadow: 0 2px 10px rgba(249, 115, 22, 0.1);
        }

        /* Efek Bayangan Air/Aurora ala Apple */
        @keyframes liquid-gradient {
            0% { background-position: 0% 50%; border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { background-position: 100% 50%; border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; transform: rotate(3deg); }
            100% { background-position: 0% 50%; border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
        }
        .apple-water-shadow {
            position: absolute;
            width: 110%;
            height: 110%;
            top: -5%;
            left: -5%;
            background: linear-gradient(45deg, rgba(2, 132, 199, 0.8), rgba(56, 189, 248, 0.8), rgba(249, 115, 22, 0.8), rgba(253, 186, 116, 0.8));
            background-size: 300% 300%;
            filter: blur(40px);
            z-index: -2;
            animation: liquid-gradient 12s ease-in-out infinite;
            opacity: 0.6;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Efek Latar Belakang Bening & Geometris -->
    <div class="glow-blue"></div>
    <div class="glow-orange"></div>
    <div class="bg-pattern"></div>

    <!-- Navigasi -->
    <nav class="fixed w-full z-50 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-3 cursor-pointer">
                    <!-- Logo Aksen BPS (Biru & Oranye) -->
                    <div style="width: 40px; height: 40px; background: #0284c7; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 20px; color: white; border-bottom: 3px solid #f97316; box-shadow: 0 4px 6px rgba(2, 132, 199, 0.2);">
                        BPS
                    </div>
                    <span style="font-weight: 800; font-size: 22px; color: #0f172a; letter-spacing: -0.5px;">Portal <span class="gradient-text-blue">Magang</span></span>
                </div>
                
                <div>
                    <a href="/app/login" class="btn-secondary" style="padding: 10px 24px; font-size: 14px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                        Masuk Dasbor
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bagian Hero Utama -->
    <main style="padding-top: 130px; padding-bottom: 60px;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div style="display: grid; grid-template-columns: 1fr; gap: 64px; align-items: center;" class="lg:grid-cols-2">
                
                <!-- Teks Kiri -->
                <div style="padding-right: 10px;">
                    <div class="badge">
                        <span style="font-size: 14px; color: #c2410c; font-weight: 800;">🎓 Pendaftaran PKL & Magang Mahasiswa BPS</span>
                    </div>

                    <!-- Variasi Warna Teks agar Tidak Membosankan dan Kontras Terjaga -->
                    <h1 style="font-size: 3.5rem; line-height: 1.15; font-weight: 900; margin-bottom: 24px; letter-spacing: -1px; color: #0f172a;">
                        Wujudkan Riset Datamu Bersama <br />
                        <span class="gradient-text-blue">Badan Pusat </span>
                        <span class="gradient-text-orange">Statistik</span>
                    </h1>
                    
                    <p style="font-size: 1.15rem; color: #334155; margin-bottom: 36px; line-height: 1.7; max-width: 95%; font-weight: 500;">
                        Tingkatkan kompetensi akademismu dengan pengalaman Praktik Kerja Lapangan (PKL) yang nyata. Belajar mengelola, menganalisis, dan menyajikan data bersama para pakar di <strong style="color: #0284c7;">BPS Kota Malang</strong>.
                    </p>
                    
                    @php
                        try {
                            $settings = app(\App\Settings\KaidoSetting::class);
                            $registrationOpen = $settings->registration_enabled ?? true;
                        } catch (\Exception $e) {
                            $registrationOpen = true;
                        }
                    @endphp

                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <a href="{{ route('socialite.filament.admin.oauth.redirect', 'google') }}" class="btn-primary">
                            <!-- Ikon Google Putih -->
                            <svg style="width: 20px; height: 20px; margin-right: 8px;" fill="currentColor" viewBox="0 0 24 24"><path d="M12.24 10.285V14.4h6.806c-.275 1.765-2.056 5.174-6.806 5.174-4.095 0-7.439-3.389-7.439-7.574s3.345-7.574 7.439-7.574c2.33 0 3.891.989 4.785 1.849l3.254-3.138C18.189 1.186 15.479 0 12.24 0c-6.635 0-12 5.365-12 12s5.365 12 12 12c6.926 0 11.52-4.869 11.52-11.726 0-.788-.085-1.39-.189-1.989H12.24z"/></svg>
                            {{ $registrationOpen ? 'Daftar / Masuk dengan Google' : 'Masuk dengan Google' }}
                        </a>
                    </div>
                    
                    @if(!$registrationOpen)
                    <div style="margin-top: 12px; color: #ea580c; font-size: 13px; font-weight: 700; background: #fff7ed; padding: 8px 12px; border-radius: 8px; border: 1px solid #fed7aa; display: inline-block;">
                        ⚠️ Pendaftaran magang baru saat ini sedang ditutup.
                    </div>
                    @endif
                    
                    <div style="margin-top: 32px; display: flex; align-items: center; gap: 12px; color: #475569; font-size: 14px; font-weight: 600;">
                        <svg style="width: 22px; height: 22px; color: #0284c7;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Terbuka Khusus Mahasiswa (D3/D4/S1)
                    </div>
                </div>

                <!-- Gambar Kanan (Animasi Floating) -->
                <div style="position: relative; padding: 20px;">
                    <!-- Efek bayangan air/fluid ala Apple -->
                    <div class="apple-water-shadow"></div>
                    
                    <!-- Area Gambar -->
                    <div class="hero-img-container">
                        <!-- PENTING: User bisa mengganti src ini dengan foto depan BPS Malang yang asli -->
                        <img src="/bps_malang.jpg" onerror="this.src='https://images.unsplash.com/photo-1577495508048-b635879837f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'" alt="Kantor BPS Kota Malang" style="width: 100%; height: 450px; object-fit: cover; display: block;" />
                    </div>
                </div>
                
            </div>
        </div>
    </main>

    <!-- Bagian Informasi Kontak (Menunggu Data dari Atasan) -->
    <section style="padding: 20px 0 30px 0; position: relative;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px -10px rgba(2, 132, 199, 0.1); border: 1px solid rgba(255, 255, 255, 0.5); text-align: center;">
                <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Butuh Informasi Lebih Lanjut?</h3>
                <p style="color: #475569; margin-bottom: 24px; font-weight: 500;">Jika ingin menanyakan lebih detail, silakan hubungi kami melalui:</p>
                
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 24px;">
                    <!-- Email -->
                    <div style="display: flex; align-items: center; gap: 16px; background: white; padding: 16px 24px; border-radius: 12px; border: 1px solid #e2e8f0; min-width: 200px;">
                        <div style="width: 48px; height: 48px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div style="text-align: left;">
                            <div style="font-size: 13px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Email</div>
                            <div style="font-weight: 800; color: #94a3b8; font-size: 15px;">-</div>
                        </div>
                    </div>
                    
                    <!-- WA -->
                    <div style="display: flex; align-items: center; gap: 16px; background: white; padding: 16px 24px; border-radius: 12px; border: 1px solid #e2e8f0; min-width: 200px;">
                        <div style="width: 48px; height: 48px; background: #dcfce7; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div style="text-align: left;">
                            <div style="font-size: 13px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">WhatsApp</div>
                            <div style="font-weight: 800; color: #94a3b8; font-size: 15px;">-</div>
                        </div>
                    </div>
                    
                    <!-- Address -->
                    <div style="display: flex; align-items: center; gap: 16px; background: white; padding: 16px 24px; border-radius: 12px; border: 1px solid #e2e8f0; min-width: 200px;">
                        <div style="width: 48px; height: 48px; background: #fff7ed; color: #ea580c; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div style="text-align: left;">
                            <div style="font-size: 13px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Alamat</div>
                            <div style="font-weight: 800; color: #94a3b8; font-size: 15px;">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>
</html>
