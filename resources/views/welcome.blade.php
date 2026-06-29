<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Caberawit — TPQ Al-washiyah Markoni</title>
    <meta name="description" content="Platform manajemen presensi santriwan dan santriwati TPQ Al-washiyah Markoni. Memudahkan pengurus dalam memantau kehadiran dan perkembangan generasi penerus.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        /* Custom animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float-delayed {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .animate-float-delayed {
            animation: float-delayed 5s ease-in-out infinite 2s;
        }
        /* Glassmorphism utilities */
        .glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        /* Scroll reveal animation */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        /* Mobile menu */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
            opacity: 0;
        }
        .mobile-menu.open {
            max-height: 400px;
            opacity: 1;
        }
        /* Count up */
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        .text-shimmer {
            background: linear-gradient(90deg, #fff 0%, #34d399 50%, #fff 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }
        /* Floating particles */
        @keyframes particle-float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 0.6; }
            25% { transform: translate(10px, -20px) rotate(90deg); opacity: 1; }
            50% { transform: translate(-5px, -40px) rotate(180deg); opacity: 0.6; }
            75% { transform: translate(15px, -20px) rotate(270deg); opacity: 0.8; }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Decorative Background Shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[10%] -right-[5%] w-[300px] md:w-[500px] h-[300px] md:h-[500px] rounded-full bg-emerald-600/20 blur-[120px]"></div>
        <div class="absolute top-[40%] -left-[10%] w-[250px] md:w-[400px] h-[250px] md:h-[400px] rounded-full bg-teal-600/20 blur-[100px]"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-[350px] md:w-[600px] h-[350px] md:h-[600px] rounded-full bg-blue-600/10 blur-[120px]"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-2 md:gap-3 cursor-pointer">
                    <div class="w-9 h-9 md:w-10 md:h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 p-[2px] shadow-lg shadow-emerald-500/20">
                        <div class="w-full h-full bg-slate-900 rounded-[10px] flex items-center justify-center">
                            <i class="fas fa-book-open text-emerald-400 text-xs md:text-sm"></i>
                        </div>
                    </div>
                    <span class="font-bold text-base md:text-xl tracking-tight text-white">TPQ Al-Washiyah Markoni</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#home" class="text-slate-300 hover:text-emerald-400 font-medium transition-colors text-sm uppercase tracking-wider">Home</a>
                    <a href="#visimisi" class="text-slate-300 hover:text-emerald-400 font-medium transition-colors text-sm uppercase tracking-wider">Visi & Misi</a>
                    <a href="#agenda" class="text-slate-300 hover:text-emerald-400 font-medium transition-colors text-sm uppercase tracking-wider">Agenda</a>
                    <a href="#profil" class="text-slate-300 hover:text-emerald-400 font-medium transition-colors text-sm uppercase tracking-wider">Profil</a>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="ml-4 px-6 py-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 text-slate-950 font-semibold hover:from-emerald-400 hover:to-teal-400 transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 flex items-center gap-2">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="ml-4 px-6 py-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 text-slate-950 font-semibold hover:from-emerald-400 hover:to-teal-400 transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i> Login Pengurus
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button class="w-10 h-10 rounded-xl glass-card flex items-center justify-center text-slate-300 hover:text-white focus:outline-none active:scale-95 transition-all" id="mobileMenuBtn" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-lg" id="mobileMenuIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div class="mobile-menu md:hidden" id="mobileMenu">
                <div class="py-4 space-y-1 border-t border-white/10">
                    <a href="#home" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-emerald-400 hover:bg-white/5 font-medium transition-all" onclick="closeMobileMenu()">
                        <i class="fas fa-home mr-3 text-emerald-400 w-5 text-center"></i> Home
                    </a>
                    <a href="#visimisi" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-emerald-400 hover:bg-white/5 font-medium transition-all" onclick="closeMobileMenu()">
                        <i class="fas fa-eye mr-3 text-teal-400 w-5 text-center"></i> Visi & Misi
                    </a>
                    <a href="#agenda" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-emerald-400 hover:bg-white/5 font-medium transition-all" onclick="closeMobileMenu()">
                        <i class="fas fa-calendar-alt mr-3 text-blue-400 w-5 text-center"></i> Agenda
                    </a>
                    <a href="#profil" class="block px-4 py-3 rounded-xl text-slate-300 hover:text-emerald-400 hover:bg-white/5 font-medium transition-all" onclick="closeMobileMenu()">
                        <i class="fas fa-mosque mr-3 text-amber-400 w-5 text-center"></i> Profil
                    </a>
                    <div class="pt-3 px-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="block w-full px-6 py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-slate-950 font-bold text-center shadow-lg shadow-emerald-500/25 active:scale-95 transition-transform">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full px-6 py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-slate-950 font-bold text-center shadow-lg shadow-emerald-500/25 active:scale-95 transition-transform">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login Pengurus
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section / Home -->
    <section id="home" class="relative pt-28 pb-16 lg:pt-48 lg:pb-32 overflow-hidden z-10 min-h-screen flex items-center">
        <!-- Video Background -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <video autoplay loop muted playsinline class="w-full h-full object-cover opacity-50 mix-blend-luminosity">
                <source src="{{ asset('videos/background.mp4') }}" type="video/mp4">
            </video>
            <!-- Overlay to blend with the theme and ensure text readability -->
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/60 via-slate-950/40 to-slate-950"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <!-- Text Content -->
                <div class="text-center lg:text-left z-10">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-card text-emerald-400 text-xs md:text-sm font-medium mb-4 md:mb-6">
                        <span class="relative flex h-2.5 w-2.5 md:h-3 md:w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-full w-full bg-emerald-500"></span>
                        </span>
                        Absensi Caberawit
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold tracking-tight mb-4 md:mb-6 text-white leading-tight">
                        Membangun Generasi <br class="hidden sm:block">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-300">Penerus Unggul</span>
                    </h1>
                    <p class="text-base md:text-lg text-slate-400 mb-6 md:mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Platform manajemen presensi santriwan dan santriwati TPQ Al-washiyah markoni. Memudahkan pengurus dalam memantau kehadiran dan perkembangan generasi penerus secara real-time dan terintegrasi.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center lg:justify-start">
                        <a href="#profil" class="px-6 md:px-8 py-3 md:py-4 rounded-full bg-emerald-500 text-slate-950 font-bold hover:bg-emerald-400 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(16,185,129,0.3)] flex items-center justify-center gap-2 active:scale-95">
                            Kenali Kami Lebih Dekat <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#agenda" class="px-6 md:px-8 py-3 md:py-4 rounded-full glass-card hover:bg-white/10 transition-all font-medium text-white flex items-center justify-center gap-2 active:scale-95">
                            <i class="far fa-calendar-alt"></i> Lihat Agenda
                        </a>
                    </div>
                </div>

                <!-- Hero Graphic / Illustration -->
                <div class="relative hidden lg:block z-10">
                    <div class="relative w-full h-[500px]">
                        <!-- Main Card Floating -->
                        <div class="absolute top-10 right-10 w-72 glass-card rounded-2xl p-6 shadow-2xl animate-float border border-white/10 z-20">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-xl">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white">Santri Aktif</h3>
                                    <p class="text-emerald-400 text-sm font-medium">{{ $totalSantri }} Terdaftar</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="h-2 bg-slate-700/50 rounded-full w-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 w-3/4 rounded-full"></div>
                                </div>
                                <div class="h-2 bg-slate-700/50 rounded-full w-4/5"></div>
                            </div>
                        </div>

                        <!-- Secondary Card Floating -->
                        <div class="absolute bottom-10 left-0 w-64 glass-card rounded-2xl p-5 shadow-2xl animate-float-delayed border border-white/10 z-10">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-white text-sm">Tenaga Pendidik</h3>
                                <i class="fas fa-chalkboard-teacher text-teal-400"></i>
                            </div>
                            <div class="flex gap-3 items-center">
                                <div class="w-10 h-10 rounded-lg bg-teal-500/20 flex items-center justify-center text-teal-400">
                                    <span class="text-lg font-bold">{{ $totalPengurus }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-200">Pengurus Aktif</p>
                                    <p class="text-xs text-slate-400">Siap Membimbing</p>
                                </div>
                            </div>
                        </div>

                        <!-- Abstract Circle Element -->
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[350px] h-[350px] rounded-full border border-slate-700/50 border-dashed animate-[spin_20s_linear_infinite]"></div>
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[250px] h-[250px] rounded-full border border-emerald-500/30 animate-[spin_15s_linear_infinite_reverse]"></div>
                    </div>
                </div>

                <!-- Mobile Hero Visual (visible only on mobile) -->
                <div class="lg:hidden flex justify-center mt-4">
                    <div class="grid grid-cols-2 gap-3 w-full max-w-sm">
                        <div class="glass-card rounded-2xl p-4 border border-white/10 text-center">
                            <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-lg mx-auto mb-2">
                                <i class="fas fa-users"></i>
                            </div>
                            <p class="text-xl font-bold text-white" data-welcome-count="{{ $totalSantri }}">0</p>
                            <p class="text-xs text-slate-400">Santri Aktif</p>
                        </div>
                        <div class="glass-card rounded-2xl p-4 border border-white/10 text-center">
                            <div class="w-10 h-10 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400 text-lg mx-auto mb-2">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <p class="text-xl font-bold text-white" data-welcome-count="{{ $totalPengurus }}">0</p>
                            <p class="text-xs text-slate-400">Pengurus</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section id="visimisi" class="py-16 md:py-24 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 md:mb-16 reveal">
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white mb-4">Visi & Misi</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-emerald-500 to-teal-400 mx-auto rounded-full"></div>
                <p class="mt-4 md:mt-6 text-slate-400 max-w-2xl mx-auto text-sm md:text-base">Tujuan mulia kami dalam mendidik generasi penerus agar menjadi insan yang faham agama dan berakhlakul karimah.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 md:gap-8">
                <!-- Visi -->
                <div class="glass-card rounded-2xl md:rounded-3xl p-6 md:p-8 hover:-translate-y-2 transition-transform duration-300 group reveal">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-xl md:rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl md:text-3xl mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-3 md:mb-4">Visi Kami</h3>
                    <p class="text-slate-300 leading-relaxed text-base md:text-lg">
                        Mewujudkan generasi penerus yang <span class="text-emerald-400 font-medium">Alim Faqih</span>, memiliki <span class="text-emerald-400 font-medium">Akhlakul Karimah</span>, dan <span class="text-emerald-400 font-medium">Mandiri</span>, serta mampu memberikan manfaat bagi agama, nusa, dan bangsa.
                    </p>
                </div>

                <!-- Misi -->
                <div class="glass-card rounded-2xl md:rounded-3xl p-6 md:p-8 hover:-translate-y-2 transition-transform duration-300 group reveal">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-xl md:rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 text-2xl md:text-3xl mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-3 md:mb-4">Misi Kami</h3>
                    <ul class="space-y-3 md:space-y-4 text-slate-300">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-teal-400 mt-1 flex-shrink-0"></i>
                            <span>Menanamkan pemahaman agama yang kuat sejak usia dini.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-teal-400 mt-1 flex-shrink-0"></i>
                            <span>Membina karakter jujur, amanah, mujhid muzhid, rukun, kompak, dan kerjasama yang baik.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-teal-400 mt-1 flex-shrink-0"></i>
                            <span>Mengembangkan potensi dan kemandirian santri melalui kegiatan yang positif.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Agenda Section -->
    <section id="agenda" class="py-16 md:py-24 relative z-10 bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 md:mb-12 reveal">
                <div>
                    <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white mb-3 md:mb-4">Agenda Kegiatan</h2>
                    <div class="w-20 h-1 bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full"></div>
                </div>
                <p class="mt-3 md:mt-0 text-slate-400 max-w-md text-sm md:text-base">Jadwal kegiatan rutin dan acara mendatang di TPQ Al-washiyah markoni.</p>
            </div>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                @forelse($agendas as $agenda)
                <!-- Agenda Item -->
                <div class="glass-card rounded-2xl p-5 md:p-6 group hover:bg-slate-800/80 transition-colors reveal border-emerald-500/30 relative overflow-hidden flex flex-col h-full">
                    @if(strtolower($agenda->status) == 'spesial')
                    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl"></div>
                    @endif
                    
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div class="flex flex-col bg-slate-950/80 rounded-xl p-2.5 md:p-3 text-center border {{ strtolower($agenda->status) == 'spesial' ? 'border-emerald-500/50' : 'border-slate-700' }} min-w-[60px] md:min-w-[70px]">
                            <span class="text-xs md:text-sm text-slate-400 font-medium">{{ $agenda->type_label ?? '-' }}</span>
                            <span class="text-lg md:text-xl font-bold {{ strtolower($agenda->status) == 'spesial' ? 'text-white' : 'text-emerald-400' }}">{{ $agenda->type_value ?? '-' }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full {{ strtolower($agenda->status) == 'spesial' ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' : 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' }} text-[10px] md:text-xs font-medium border">
                            {{ $agenda->status ?? 'Rutin' }}
                        </span>
                    </div>
                    
                    <h3 class="text-lg md:text-xl font-bold text-white mb-2">{{ $agenda->title }}</h3>
                    <p class="text-slate-400 text-xs md:text-sm mb-3 md:mb-4 flex-grow">{{ $agenda->description }}</p>
                    
                    @if($agenda->media_path)
                    <div class="mb-4 rounded-xl overflow-hidden bg-slate-900 border border-slate-800 h-32 w-full relative">
                        @if($agenda->media_type == 'image')
                            <img src="{{ Storage::url($agenda->media_path) }}" alt="{{ $agenda->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @elseif($agenda->media_type == 'video')
                            <video src="{{ Storage::url($agenda->media_path) }}" class="w-full h-full object-cover" controls preload="metadata"></video>
                        @endif
                    </div>
                    @endif
                    
                    <div class="flex items-center text-xs md:text-sm text-slate-500 gap-2 mt-auto">
                        <i class="far fa-clock text-emerald-500/70"></i> {{ $agenda->time ?? '-' }}
                    </div>
                </div>
                @empty
                <div class="col-span-full glass-card rounded-2xl p-8 text-center border-dashed border-slate-700 reveal">
                    <div class="w-16 h-16 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-500 text-2xl">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Belum Ada Agenda</h3>
                    <p class="text-slate-400">Saat ini belum ada agenda kegiatan yang dijadwalkan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Profil Section -->
    <section id="profil" class="py-16 md:py-24 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card rounded-2xl md:rounded-[40px] p-6 md:p-8 lg:p-12 overflow-hidden relative reveal">
                <div class="absolute top-0 right-0 w-full h-full bg-gradient-to-l from-emerald-900/20 to-transparent"></div>
                <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center relative z-10">
                    <div>
                        <span class="text-emerald-400 font-semibold tracking-wider text-xs md:text-sm uppercase mb-2 block">Tentang Kami</span>
                        <h2 class="text-2xl md:text-3xl lg:text-5xl font-bold text-white mb-4 md:mb-6 leading-tight">Mendidik dengan Hati, Membangun Generasi</h2>
                        <p class="text-slate-300 text-sm md:text-lg mb-4 md:mb-6 leading-relaxed">
                            TPQ Al-washiyah Markoni merupakan wadah pendidikan non-formal yang berfokus pada pembinaan anak-anak usia dini hingga pra-remaja. Kami berkomitmen menyediakan lingkungan belajar yang aman, nyaman, dan Islami.
                        </p>
                        <p class="text-slate-400 text-sm md:text-base mb-6 md:mb-8 leading-relaxed">
                            Dengan sistem informasi absensi ini, kami berupaya mengintegrasikan teknologi dalam pemantauan kedisiplinan santri, memudahkan komunikasi antara pengurus, serta memastikan setiap perkembangan anak tercatat dengan baik.
                        </p>
                        
                        <div class="flex gap-6 md:gap-8">
                            <div>
                                <h4 class="text-2xl md:text-3xl font-bold text-white mb-1" data-welcome-count="{{ $totalSantri }}">0</h4>
                                <span class="text-xs md:text-sm text-slate-400">Santri Aktif</span>
                            </div>
                            <div>
                                <h4 class="text-2xl md:text-3xl font-bold text-white mb-1" data-welcome-count="{{ $totalPengurus }}">0</h4>
                                <span class="text-xs md:text-sm text-slate-400">Tenaga Pendidik</span>
                            </div>
                            <div>
                                <h4 class="text-2xl md:text-3xl font-bold text-white mb-1" data-welcome-count="{{ $totalKelas }}">0</h4>
                                <span class="text-xs md:text-sm text-slate-400">Kelas Belajar</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <!-- Abstract Design -->
                        <div class="aspect-square rounded-2xl md:rounded-3xl overflow-hidden relative glass flex items-center justify-center">
                            <div class="absolute inset-0 bg-gradient-to-tr from-emerald-500/20 to-teal-500/20"></div>
                            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
                            <div class="text-center z-10 p-6 md:p-8">
                                <i class="fas fa-mosque text-5xl md:text-6xl text-emerald-400 mb-4 md:mb-6 drop-shadow-[0_0_15px_rgba(52,211,153,0.5)]"></i>
                                <h3 class="text-xl md:text-2xl font-bold text-white mb-2">TPQ Al-washiyah markoni</h3>
                                <p class="text-slate-300 text-xs md:text-sm">Pusat Pembinaan Generasi Penerus</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 pt-12 md:pt-16 pb-6 md:pb-8 border-t border-slate-800 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 mb-8 md:mb-12">
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-4 md:mb-6">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-emerald-500 to-teal-400 p-[2px]">
                            <div class="w-full h-full bg-slate-900 rounded-[6px] flex items-center justify-center">
                                <i class="fas fa-book-open text-emerald-400 text-xs"></i>
                            </div>
                        </div>
                        <span class="font-bold text-lg text-white">Absensi Caberawit</span>
                    </div>
                    <p class="text-slate-400 text-sm mb-4 md:mb-6 max-w-sm">
                       Selalu libatkan dirimu dengan jalannya allah, maka segala sesuatu akan di mudahkan oleh allah
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-3 md:mb-4 text-sm md:text-base">Tautan Cepat</h4>
                    <ul class="space-y-2 text-xs md:text-sm text-slate-400">
                        <li><a href="#home" class="hover:text-emerald-400 transition-colors">Home</a></li>
                        <li><a href="#visimisi" class="hover:text-emerald-400 transition-colors">Visi & Misi</a></li>
                        <li><a href="#agenda" class="hover:text-emerald-400 transition-colors">Agenda</a></li>
                        <li><a href="#profil" class="hover:text-emerald-400 transition-colors">Profil</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-3 md:mb-4 text-sm md:text-base">Akses Sistem</h4>
                    <ul class="space-y-2 text-xs md:text-sm text-slate-400">
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="hover:text-emerald-400 transition-colors">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-emerald-400 transition-colors">Login Pengurus</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-emerald-400 transition-colors">Daftar Akun Baru</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="pt-6 md:pt-8 border-t border-slate-800 text-center flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-500 text-xs md:text-sm">
                    &copy; 2026 TPQ Al-Washiyah Markoni. Semua Hak Dilindungi.
                </p>
                <div class="flex space-x-3">
                    <a href="https://www.instagram.com/tpq_alwashiyyah/" class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-800 transition-all active:scale-95">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <!-- <a href="#" class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-800 transition-all active:scale-95">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-800 transition-all active:scale-95">
                        <i class="fab fa-youtube"></i>
                    </a> -->
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // ========== NAVBAR SCROLL EFFECT ==========
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-slate-950/80', 'shadow-lg');
                navbar.classList.remove('glass');
            } else {
                navbar.classList.remove('bg-slate-950/80', 'shadow-lg');
                navbar.classList.add('glass');
            }
        });

        // ========== MOBILE MENU TOGGLE ==========
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('mobileMenuIcon');
            menu.classList.toggle('open');
            
            if (menu.classList.contains('open')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }

        function closeMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('mobileMenuIcon');
            menu.classList.remove('open');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }

        // ========== SCROLL REVEAL ==========
        const revealElements = document.querySelectorAll('.reveal');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

        revealElements.forEach(el => revealObserver.observe(el));

        // ========== COUNT UP ANIMATION ==========
        const welcomeCountElements = document.querySelectorAll('[data-welcome-count]');
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.welcomeCount);
                    const duration = 1500;
                    const startTime = performance.now();
                    
                    const update = (currentTime) => {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        
                        const current = Math.round(target * eased);
                        // Add "+" suffix if value > certain number for realism
                        el.textContent = current + (target >= 10 && progress >= 1 ? '+' : '');
                        
                        if (progress < 1) requestAnimationFrame(update);
                    };
                    requestAnimationFrame(update);
                    countObserver.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        welcomeCountElements.forEach(el => countObserver.observe(el));
    </script>
</body>
</html>
