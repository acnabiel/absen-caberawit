@extends('layouts.app')

@section('title', 'Data Kehadiran - Absensi Caberawit')
@section('header', 'Data Kehadiran Santri')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="p-5 lg:p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <form action="{{ route('attendances.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto">
            <label for="tanggal" class="font-bold text-slate-700 text-sm whitespace-nowrap">Pilih Tanggal:</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal', $tanggal) }}" class="rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-3 py-2 border text-sm transition-all w-full sm:w-auto" onchange="this.form.submit()">
        </form>
        <a href="{{ route('attendances.create', ['tanggal' => request('tanggal', $tanggal)]) }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all shadow-sm shadow-emerald-500/20 text-center whitespace-nowrap w-full sm:w-auto flex items-center justify-center gap-2 active:scale-95">
            <i class="fas fa-edit"></i> Isi/Ubah Absensi
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="py-3 px-6 font-semibold">No</th>
                    <th class="py-3 px-6 font-semibold">NIS</th>
                    <th class="py-3 px-6 font-semibold">Nama</th>
                    <th class="py-3 px-6 font-semibold">Kelas</th>
                    <th class="py-3 px-6 font-semibold text-center">Status</th>
                    <th class="py-3 px-6 font-semibold">Keterangan</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-slate-100">
                @forelse($attendances as $index => $attendance)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="py-4 px-6 text-slate-500">{{ $index + 1 }}</td>
                    <td class="py-4 px-6 font-medium text-slate-600">{{ $attendance->santri->nis ?? '-' }}</td>
                    <td class="py-4 px-6 font-bold text-slate-800">{{ $attendance->santri->nama ?? '-' }}</td>
                    <td class="py-4 px-6 text-slate-600">{{ $attendance->santri->kelas ?? '-' }}</td>
                    <td class="py-4 px-6 text-center">
                        @if($attendance->status == 'hadir')
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold border border-emerald-100"><i class="fas fa-check-circle mr-1"></i> Hadir</span>
                        @elseif($attendance->status == 'sakit')
                            <span class="px-2.5 py-1 bg-amber-50 text-amber-600 rounded-lg text-xs font-bold border border-amber-100"><i class="fas fa-notes-medical mr-1"></i> Sakit</span>
                        @elseif($attendance->status == 'izin')
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold border border-blue-100"><i class="fas fa-envelope-open-text mr-1"></i> Izin</span>
                        @else
                            <span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-lg text-xs font-bold border border-rose-100"><i class="fas fa-times-circle mr-1"></i> Alpa</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-slate-500 text-sm italic">{{ $attendance->keterangan ?: '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 px-6 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-300 text-2xl">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-600">Belum ada data absensi untuk tanggal ini.</p>
                                <p class="text-sm mt-1">Silakan klik tombol "Isi/Ubah Absensi" di atas.</p>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
