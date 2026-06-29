@extends('layouts.app')

@section('title', 'Isi Absensi - Absensi Caberawit')
@section('header', 'Form Pengisian Absensi')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="p-5 lg:p-6 border-b border-slate-100 bg-slate-50/50">
        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-500">
                <i class="fas fa-calendar-check"></i>
            </div>
            Absensi Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
        </h3>
        <p class="text-sm text-slate-500 mt-2 ml-10">Pastikan Anda menyimpan data setelah melakukan perubahan status.</p>
    </div>

    <form action="{{ route('attendances.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-white text-slate-500 text-xs uppercase tracking-wider border-b border-slate-100">
                        <th class="py-3 px-6 font-semibold w-12 text-center">No</th>
                        <th class="py-3 px-6 font-semibold w-64">Nama Santri (Kelas)</th>
                        <th class="py-3 px-6 font-semibold text-center">Status Kehadiran</th>
                        <th class="py-3 px-6 font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($santris as $index => $santri)
                        @php
                            $status = old("attendances.{$santri->id}.status", $existingAttendances[$santri->id]->status ?? 'hadir');
                            $keterangan = old("attendances.{$santri->id}.keterangan", $existingAttendances[$santri->id]->keterangan ?? '');
                        @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-6 text-center text-slate-500">{{ $index + 1 }}</td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-800">{{ $santri->nama }}</div>
                            <div class="text-xs text-slate-500 font-medium mt-0.5">NIS: {{ $santri->nis }} | Kelas: {{ $santri->kelas }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex justify-center space-x-3 sm:space-x-4">
                                <label class="inline-flex items-center cursor-pointer group">
                                    <input type="radio" name="attendances[{{ $santri->id }}][status]" value="hadir" {{ $status == 'hadir' ? 'checked' : '' }} class="form-radio text-emerald-500 focus:ring-emerald-500 border-slate-300 w-4 h-4 transition-all">
                                    <span class="ml-2 text-sm font-medium text-slate-700 group-hover:text-emerald-600 transition-colors">Hadir</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer group">
                                    <input type="radio" name="attendances[{{ $santri->id }}][status]" value="sakit" {{ $status == 'sakit' ? 'checked' : '' }} class="form-radio text-amber-500 focus:ring-amber-500 border-slate-300 w-4 h-4 transition-all">
                                    <span class="ml-2 text-sm font-medium text-slate-700 group-hover:text-amber-600 transition-colors">Sakit</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer group">
                                    <input type="radio" name="attendances[{{ $santri->id }}][status]" value="izin" {{ $status == 'izin' ? 'checked' : '' }} class="form-radio text-blue-500 focus:ring-blue-500 border-slate-300 w-4 h-4 transition-all">
                                    <span class="ml-2 text-sm font-medium text-slate-700 group-hover:text-blue-600 transition-colors">Izin</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer group">
                                    <input type="radio" name="attendances[{{ $santri->id }}][status]" value="alpa" {{ $status == 'alpa' ? 'checked' : '' }} class="form-radio text-rose-500 focus:ring-rose-500 border-slate-300 w-4 h-4 transition-all">
                                    <span class="ml-2 text-sm font-medium text-slate-700 group-hover:text-rose-600 transition-colors">Alpa</span>
                                </label>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <input type="text" name="attendances[{{ $santri->id }}][keterangan]" value="{{ $keterangan }}" class="w-full min-w-[200px] rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-3 py-2 border text-sm transition-all" placeholder="Opsional...">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-12 px-6 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center gap-3">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-300 text-2xl">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-600">Belum ada santri yang terdaftar dengan status Aktif.</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-5 lg:p-6 border-t border-slate-100 bg-slate-50/80 flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3">
            <a href="{{ route('attendances.index', ['tanggal' => $tanggal]) }}" class="px-6 py-2.5 border border-slate-200 shadow-sm text-sm font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all text-center">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 border border-transparent shadow-sm shadow-emerald-500/20 text-sm font-semibold rounded-xl text-white bg-emerald-500 hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all text-center active:scale-95">
                <i class="fas fa-save mr-2"></i> Simpan Kehadiran
            </button>
        </div>
    </form>
</div>
@endsection
