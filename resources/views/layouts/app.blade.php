<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi Caberawit')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: #f8fafc;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Mobile sidebar overlay */
        .sidebar-overlay {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        /* Mobile sidebar transform */
        .sidebar-mobile {
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-mobile.open {
            transform: translateX(0);
        }

        /* Animations */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.2); }
            50% { box-shadow: 0 0 20px 5px rgba(16, 185, 129, 0.15); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        .pulse-glow {
            animation: pulse-glow 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">

    <div class="flex h-screen overflow-hidden bg-slate-50">

        <!-- Mobile Sidebar Overlay -->
        <div class="sidebar-overlay fixed inset-0 bg-black/50 z-30 lg:hidden" id="sidebarOverlay" onclick="toggleSidebar()"></div>
        
        <!-- Sidebar -->
        <aside class="sidebar-mobile lg:!transform-none fixed lg:relative w-72 lg:w-64 h-full bg-slate-900 text-slate-300 flex flex-col z-40 shadow-2xl" id="sidebar">
            <!-- Sidebar Header / Logo -->
            <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800/60 bg-slate-900/50 flex-shrink-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 p-[2px] shadow-lg shadow-emerald-500/20">
                    <div class="w-full h-full bg-slate-900 rounded-[10px] flex items-center justify-center">
                        <i class="fas fa-book-open text-emerald-400 text-sm"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <h1 class="text-lg font-bold text-white tracking-tight">Caberawit</h1>
                    <p class="text-[10px] text-emerald-400 tracking-wider uppercase font-medium">Sistem Absensi</p>
                </div>
                <!-- Close button for mobile -->
                <button class="lg:hidden w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-700 transition-colors" onclick="toggleSidebar()">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <p class="px-2 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-4">Menu Utama</p>
                
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('dashboard') ? 'bg-emerald-500/20' : 'bg-slate-800 group-hover:bg-slate-700' }} transition-colors">
                        <i class="fas fa-layer-group text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <p class="px-2 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Manajemen Data</p>

                <a href="{{ route('santris.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('santris.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('santris.*') ? 'bg-emerald-500/20' : 'bg-slate-800 group-hover:bg-slate-700' }} transition-colors">
                        <i class="fas fa-users text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Data Santri</span>
                </a>

                <a href="{{ route('attendances.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('attendances.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('attendances.*') ? 'bg-emerald-500/20' : 'bg-slate-800 group-hover:bg-slate-700' }} transition-colors">
                        <i class="fas fa-calendar-check text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Absensi</span>
                </a>

                <a href="{{ route('agendas.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('agendas.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('agendas.*') ? 'bg-emerald-500/20' : 'bg-slate-800 group-hover:bg-slate-700' }} transition-colors">
                        <i class="fas fa-calendar-alt text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Agenda</span>
                </a>

                <p class="px-2 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Pengaturan</p>

                <a href="{{ route('users.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('users.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ request()->routeIs('users.*') ? 'bg-emerald-500/20' : 'bg-slate-800 group-hover:bg-slate-700' }} transition-colors">
                        <i class="fas fa-user-shield text-sm"></i>
                    </div>
                    <span class="font-medium text-sm">Akun Pengurus</span>
                </a>
            </nav>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-slate-800/60 bg-slate-900/50 flex-shrink-0">
                <div class="flex items-center mb-4 px-2">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 flex items-center justify-center text-slate-900 font-bold text-sm shadow-md mr-3 flex-shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name ?? 'User Pengurus' }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email ?? 'admin@caberawit.id' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-400 bg-slate-800/50 rounded-xl hover:bg-rose-500/10 hover:text-rose-400 border border-slate-700/50 hover:border-rose-500/30 transition-all duration-200">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            
            <!-- Top Header -->
            <header class="h-16 lg:h-20 glass-header z-10 flex items-center justify-between px-4 lg:px-8 sticky top-0 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <!-- Hamburger Menu for Mobile -->
                    <button class="lg:hidden w-10 h-10 rounded-xl bg-white shadow-sm border border-slate-200 flex items-center justify-center text-slate-600 hover:text-emerald-500 hover:border-emerald-200 hover:bg-emerald-50 transition-all active:scale-95" onclick="toggleSidebar()" id="hamburgerBtn">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                    <h2 class="text-lg lg:text-2xl font-bold text-slate-800 tracking-tight">
                        @yield('header')
                    </h2>
                </div>
                
                <!-- Quick Actions -->
                <div class="flex items-center gap-2 lg:gap-4">
                    <div class="hidden sm:flex items-center gap-2 px-3 lg:px-4 py-1.5 lg:py-2 bg-white rounded-full shadow-sm border border-slate-200 text-xs lg:text-sm font-medium text-slate-600">
                        <i class="far fa-calendar text-emerald-500"></i>
                        <span class="hidden md:inline">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
                        <span class="md:hidden">{{ \Carbon\Carbon::now()->translatedFormat('d/m/Y') }}</span>
                    </div>
                    <a href="{{ url('/') }}" class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-white shadow-sm border border-slate-200 flex items-center justify-center text-slate-500 hover:text-emerald-500 hover:border-emerald-200 hover:bg-emerald-50 transition-all" title="Lihat Landing Page">
                        <i class="fas fa-home"></i>
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 lg:p-8 relative">
                <!-- Background Decorative Blob -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none -z-10"></div>
                
                <div class="max-w-7xl mx-auto">
                    <!-- Session Alerts -->
                    @if (session('success'))
                        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 shadow-sm animate-[slideIn_0.3s_ease-out]">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-emerald-800 font-semibold text-sm">Berhasil!</h3>
                                <p class="text-emerald-600 text-sm mt-0.5">{{ session('success') }}</p>
                            </div>
                            <button onclick="this.parentElement.style.display='none'" class="ml-auto text-emerald-400 hover:text-emerald-600 flex-shrink-0">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3 shadow-sm animate-[slideIn_0.3s_ease-out]">
                            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 flex-shrink-0 mt-0.5">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-rose-800 font-semibold text-sm">Terjadi Kesalahan!</h3>
                                <p class="text-rose-600 text-sm mt-0.5">{{ session('error') }}</p>
                            </div>
                            <button onclick="this.parentElement.style.display='none'" class="ml-auto text-rose-400 hover:text-rose-600 flex-shrink-0">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
            
        </div>
        
    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.classList.toggle('overflow-hidden');
        }

        // Close sidebar on window resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.classList.remove('overflow-hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
