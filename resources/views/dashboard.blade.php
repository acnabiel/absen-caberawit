@extends('layouts.app')

@section('title', 'Dashboard - Absensi Caberawit')
@section('header', 'Dashboard Statistik')

@section('content')
<!-- Welcome Banner -->
<div class="mb-8 p-6 lg:p-8 rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white shadow-xl relative overflow-hidden group">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10 mix-blend-overlay"></div>
    <div class="absolute -right-20 -top-20 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl group-hover:bg-emerald-500/30 transition-all duration-700"></div>
    <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-teal-500/20 rounded-full blur-3xl group-hover:bg-teal-500/30 transition-all duration-700"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 lg:gap-6">
        <div>
            <h2 class="text-2xl lg:text-3xl font-bold mb-2 tracking-tight">Selamat datang, {{ explode(' ', Auth::user()->name ?? 'Pengurus')[0] }}! 👋</h2>
            <p class="text-slate-300 text-sm md:text-base max-w-xl">
                Pantau terus perkembangan kehadiran santriwan dan santriwati. Semangat mendidik generasi penerus agar menjadi insan yang alim faqih dan berakhlakul karimah.
            </p>
        </div>
        <div class="flex-shrink-0 hidden sm:block">
            <div class="w-16 h-16 lg:w-20 lg:h-20 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 flex items-center justify-center text-3xl lg:text-4xl shadow-inner pulse-glow">
                🕌
            </div>
        </div>
    </div>
</div>

<!-- Main Stats - 4 Cards -->
<h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Ringkasan Data</h3>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-10">
    <!-- Total Santri Card -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 lg:w-32 h-24 lg:h-32 bg-emerald-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3 lg:mb-4">
            <div class="p-3 lg:p-4 bg-emerald-100/50 rounded-xl lg:rounded-2xl text-emerald-600">
                <i class="fas fa-users text-lg lg:text-2xl"></i>
            </div>
            <span class="hidden sm:inline-block px-2 lg:px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] lg:text-xs font-bold rounded-full border border-emerald-100">Total Aktif</span>
        </div>
        <div>
            <h4 class="text-2xl lg:text-4xl font-extrabold text-slate-800 tracking-tight" data-count="{{ $totalSantri }}">0</h4>
            <p class="text-slate-500 text-xs lg:text-sm mt-1 font-medium">Santri Terdaftar</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-400 to-teal-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
    
    <!-- Total Pengurus Card -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 lg:w-32 h-24 lg:h-32 bg-blue-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3 lg:mb-4">
            <div class="p-3 lg:p-4 bg-blue-100/50 rounded-xl lg:rounded-2xl text-blue-600">
                <i class="fas fa-user-shield text-lg lg:text-2xl"></i>
            </div>
            <span class="hidden sm:inline-block px-2 lg:px-3 py-1 bg-blue-50 text-blue-600 text-[10px] lg:text-xs font-bold rounded-full border border-blue-100">Pengurus</span>
        </div>
        <div>
            <h4 class="text-2xl lg:text-4xl font-extrabold text-slate-800 tracking-tight" data-count="{{ $totalPengurus }}">0</h4>
            <p class="text-slate-500 text-xs lg:text-sm mt-1 font-medium">Tenaga Pendidik</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>

    <!-- Santriwan Card -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 lg:w-32 h-24 lg:h-32 bg-cyan-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3 lg:mb-4">
            <div class="p-3 lg:p-4 bg-cyan-100/50 rounded-xl lg:rounded-2xl text-cyan-600">
                <i class="fas fa-male text-lg lg:text-2xl"></i>
            </div>
            <span class="hidden sm:inline-block px-2 lg:px-3 py-1 bg-cyan-50 text-cyan-600 text-[10px] lg:text-xs font-bold rounded-full border border-cyan-100">Laki-laki</span>
        </div>
        <div>
            <h4 class="text-2xl lg:text-4xl font-extrabold text-slate-800 tracking-tight" data-count="{{ $totalSantriwan }}">0</h4>
            <p class="text-slate-500 text-xs lg:text-sm mt-1 font-medium">Santriwan</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-400 to-sky-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>

    <!-- Santriwati Card -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 lg:w-32 h-24 lg:h-32 bg-pink-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3 lg:mb-4">
            <div class="p-3 lg:p-4 bg-pink-100/50 rounded-xl lg:rounded-2xl text-pink-600">
                <i class="fas fa-female text-lg lg:text-2xl"></i>
            </div>
            <span class="hidden sm:inline-block px-2 lg:px-3 py-1 bg-pink-50 text-pink-600 text-[10px] lg:text-xs font-bold rounded-full border border-pink-100">Perempuan</span>
        </div>
        <div>
            <h4 class="text-2xl lg:text-4xl font-extrabold text-slate-800 tracking-tight" data-count="{{ $totalSantriwati }}">0</h4>
            <p class="text-slate-500 text-xs lg:text-sm mt-1 font-medium">Santriwati</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-pink-400 to-rose-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
</div>

<!-- Attendance Stats Today -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-4 gap-2">
    <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider">
        Statistik Kehadiran Hari Ini
    </h3>
    <div class="px-3 lg:px-4 py-1.5 bg-slate-900 text-white text-xs font-semibold rounded-full shadow-md inline-block">
        {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-10">
    <!-- Hadir -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="flex items-center gap-3 lg:gap-4">
            <div class="w-11 h-11 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-500 text-lg lg:text-xl group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] lg:text-xs font-bold uppercase tracking-wider mb-0.5 lg:mb-1">Hadir</p>
                <h4 class="text-2xl lg:text-3xl font-extrabold text-slate-800" data-count="{{ $totalHadir }}">0</h4>
            </div>
        </div>
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-10 lg:h-12 bg-emerald-400 rounded-l-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
    
    <!-- Sakit -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="flex items-center gap-3 lg:gap-4">
            <div class="w-11 h-11 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500 text-lg lg:text-xl group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300">
                <i class="fas fa-notes-medical"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] lg:text-xs font-bold uppercase tracking-wider mb-0.5 lg:mb-1">Sakit</p>
                <h4 class="text-2xl lg:text-3xl font-extrabold text-slate-800" data-count="{{ $totalSakit }}">0</h4>
            </div>
        </div>
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-10 lg:h-12 bg-amber-400 rounded-l-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
    
    <!-- Izin -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="flex items-center gap-3 lg:gap-4">
            <div class="w-11 h-11 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 text-lg lg:text-xl group-hover:scale-110 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] lg:text-xs font-bold uppercase tracking-wider mb-0.5 lg:mb-1">Izin</p>
                <h4 class="text-2xl lg:text-3xl font-extrabold text-slate-800" data-count="{{ $totalIzin }}">0</h4>
            </div>
        </div>
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-10 lg:h-12 bg-blue-400 rounded-l-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
    
    <!-- Alpa -->
    <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-6 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
        <div class="flex items-center gap-3 lg:gap-4">
            <div class="w-11 h-11 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500 text-lg lg:text-xl group-hover:scale-110 group-hover:bg-rose-500 group-hover:text-white transition-all duration-300">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <p class="text-slate-500 text-[10px] lg:text-xs font-bold uppercase tracking-wider mb-0.5 lg:mb-1">Alpa</p>
                <h4 class="text-2xl lg:text-3xl font-extrabold text-slate-800" data-count="{{ $totalAlpa }}">0</h4>
            </div>
        </div>
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-10 lg:h-12 bg-rose-400 rounded-l-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
    </div>
</div>

<!-- Chart Section -->
<div class="bg-white rounded-2xl lg:rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-10">
    <!-- Chart Header with Filters -->
    <div class="p-4 lg:p-6 border-b border-slate-100">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-800">📊 Diagram Statistik Kehadiran</h3>
                <p class="text-sm text-slate-500 mt-1" id="chartPeriodLabel">Menampilkan data hari ini</p>
            </div>
            <div class="flex rounded-xl bg-slate-100 p-1 gap-1" id="chartFilterGroup">
                <button type="button" class="chart-filter-btn px-3 lg:px-4 py-2 rounded-lg text-xs lg:text-sm font-semibold transition-all duration-200 bg-slate-900 text-white shadow-md" data-filter="today">
                    Hari Ini
                </button>
                <button type="button" class="chart-filter-btn px-3 lg:px-4 py-2 rounded-lg text-xs lg:text-sm font-semibold transition-all duration-200 text-slate-600 hover:bg-white/60" data-filter="week">
                    Minggu Ini
                </button>
                <button type="button" class="chart-filter-btn px-3 lg:px-4 py-2 rounded-lg text-xs lg:text-sm font-semibold transition-all duration-200 text-slate-600 hover:bg-white/60" data-filter="month">
                    Bulan Ini
                </button>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="p-4 lg:p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
            <!-- Doughnut Chart -->
            <div class="relative">
                <h4 class="text-sm font-semibold text-slate-600 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Proporsi Kehadiran
                </h4>
                <div class="flex items-center justify-center">
                    <div class="w-full max-w-[280px] lg:max-w-[320px] aspect-square relative">
                        <canvas id="doughnutChart"></canvas>
                        <!-- Center Label -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-3xl lg:text-4xl font-extrabold text-slate-800" id="centerPercentage">0%</span>
                            <span class="text-xs text-slate-500 font-medium">Kehadiran</span>
                        </div>
                    </div>
                </div>
                <!-- Legend -->
                <div class="grid grid-cols-2 gap-2 mt-4">
                    <div class="flex items-center gap-2 text-sm"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Hadir: <strong id="legendHadir">0</strong></div>
                    <div class="flex items-center gap-2 text-sm"><span class="w-3 h-3 rounded-full bg-amber-400"></span> Sakit: <strong id="legendSakit">0</strong></div>
                    <div class="flex items-center gap-2 text-sm"><span class="w-3 h-3 rounded-full bg-blue-400"></span> Izin: <strong id="legendIzin">0</strong></div>
                    <div class="flex items-center gap-2 text-sm"><span class="w-3 h-3 rounded-full bg-rose-400"></span> Alpa: <strong id="legendAlpa">0</strong></div>
                </div>
            </div>

            <!-- Bar Chart -->
            <div>
                <h4 class="text-sm font-semibold text-slate-600 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Tren Kehadiran Harian
                </h4>
                <div class="w-full" style="min-height: 300px;">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Summary Cards below chart -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4 mt-6 pt-6 border-t border-slate-100">
            <div class="text-center p-3 rounded-xl bg-emerald-50/50">
                <p class="text-2xl lg:text-3xl font-extrabold text-emerald-600" id="summaryHadir">0</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Total Hadir</p>
            </div>
            <div class="text-center p-3 rounded-xl bg-amber-50/50">
                <p class="text-2xl lg:text-3xl font-extrabold text-amber-600" id="summarySakit">0</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Total Sakit</p>
            </div>
            <div class="text-center p-3 rounded-xl bg-blue-50/50">
                <p class="text-2xl lg:text-3xl font-extrabold text-blue-600" id="summaryIzin">0</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Total Izin</p>
            </div>
            <div class="text-center p-3 rounded-xl bg-rose-50/50">
                <p class="text-2xl lg:text-3xl font-extrabold text-rose-600" id="summaryAlpa">0</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Total Alpa</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ========== COUNT UP ANIMATION ==========
    const countElements = document.querySelectorAll('[data-count]');
    const animateCount = (el) => {
        const target = parseInt(el.dataset.count);
        const duration = 1200;
        const startTime = performance.now();
        
        const update = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
            el.textContent = Math.round(target * eased);
            if (progress < 1) requestAnimationFrame(update);
        };
        requestAnimationFrame(update);
    };

    // Intersection Observer for count animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCount(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    countElements.forEach(el => observer.observe(el));

    // ========== CHART.JS SETUP ==========
    const chartColors = {
        hadir: { bg: 'rgba(16, 185, 129, 0.85)', border: '#10b981' },
        sakit: { bg: 'rgba(251, 191, 36, 0.85)', border: '#f59e0b' },
        izin:  { bg: 'rgba(59, 130, 246, 0.85)', border: '#3b82f6' },
        alpa:  { bg: 'rgba(244, 63, 94, 0.85)', border: '#f43f5e' },
    };

    // Doughnut Chart
    const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
    const doughnutChart = new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
            datasets: [{
                data: [0, 0, 0, 0],
                backgroundColor: [chartColors.hadir.bg, chartColors.sakit.bg, chartColors.izin.bg, chartColors.alpa.bg],
                borderColor: ['#fff', '#fff', '#fff', '#fff'],
                borderWidth: 3,
                borderRadius: 6,
                spacing: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { family: 'Outfit', size: 13 },
                    bodyFont: { family: 'Outfit', size: 12 },
                    cornerRadius: 12,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                            return ` ${context.label}: ${context.parsed} (${pct}%)`;
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                duration: 1200,
                easing: 'easeOutQuart'
            }
        }
    });

    // Bar Chart
    const barCtx = document.getElementById('barChart').getContext('2d');
    const barChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                { label: 'Hadir', data: [], backgroundColor: chartColors.hadir.bg, borderColor: chartColors.hadir.border, borderWidth: 1, borderRadius: 6 },
                { label: 'Sakit', data: [], backgroundColor: chartColors.sakit.bg, borderColor: chartColors.sakit.border, borderWidth: 1, borderRadius: 6 },
                { label: 'Izin',  data: [], backgroundColor: chartColors.izin.bg,  borderColor: chartColors.izin.border,  borderWidth: 1, borderRadius: 6 },
                { label: 'Alpa',  data: [], backgroundColor: chartColors.alpa.bg,  borderColor: chartColors.alpa.border,  borderWidth: 1, borderRadius: 6 },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { family: 'Outfit', size: 11 },
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { family: 'Outfit', size: 13 },
                    bodyFont: { family: 'Outfit', size: 12 },
                    cornerRadius: 12,
                    padding: 12,
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Outfit', size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        font: { family: 'Outfit', size: 11 },
                        stepSize: 1
                    }
                }
            },
            animation: {
                duration: 800,
                easing: 'easeOutQuart'
            }
        }
    });

    // ========== FETCH CHART DATA ==========
    async function fetchChartData(filter) {
        try {
            const resp = await fetch(`{{ route('dashboard.chartData') }}?filter=${filter}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await resp.json();

            // Update Doughnut
            doughnutChart.data.datasets[0].data = [data.summary.hadir, data.summary.sakit, data.summary.izin, data.summary.alpa];
            doughnutChart.update('active');

            // Center percentage
            document.getElementById('centerPercentage').textContent = data.summary.persentase_hadir + '%';

            // Update legend
            document.getElementById('legendHadir').textContent = data.summary.hadir;
            document.getElementById('legendSakit').textContent = data.summary.sakit;
            document.getElementById('legendIzin').textContent = data.summary.izin;
            document.getElementById('legendAlpa').textContent = data.summary.alpa;

            // Update summary
            document.getElementById('summaryHadir').textContent = data.summary.hadir;
            document.getElementById('summarySakit').textContent = data.summary.sakit;
            document.getElementById('summaryIzin').textContent = data.summary.izin;
            document.getElementById('summaryAlpa').textContent = data.summary.alpa;

            // Update Bar Chart
            barChart.data.labels = data.daily.map(d => d.date);
            barChart.data.datasets[0].data = data.daily.map(d => d.hadir);
            barChart.data.datasets[1].data = data.daily.map(d => d.sakit);
            barChart.data.datasets[2].data = data.daily.map(d => d.izin);
            barChart.data.datasets[3].data = data.daily.map(d => d.alpa);
            barChart.update('active');

            // Period label
            const filterLabels = { today: 'hari ini', week: 'minggu ini', month: 'bulan ini' };
            document.getElementById('chartPeriodLabel').textContent =
                `Menampilkan data ${filterLabels[filter]} (${data.period.start}${data.period.start !== data.period.end ? ' - ' + data.period.end : ''})`;
        } catch (err) {
            console.error('Failed to fetch chart data:', err);
        }
    }

    // Filter buttons
    document.querySelectorAll('.chart-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.chart-filter-btn').forEach(b => {
                b.classList.remove('bg-slate-900', 'text-white', 'shadow-md');
                b.classList.add('text-slate-600', 'hover:bg-white/60');
            });
            this.classList.add('bg-slate-900', 'text-white', 'shadow-md');
            this.classList.remove('text-slate-600', 'hover:bg-white/60');
            fetchChartData(this.dataset.filter);
        });
    });

    // Initial load
    fetchChartData('today');
});
</script>
@endpush
