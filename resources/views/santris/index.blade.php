@extends('layouts.app')

@section('title', 'Data Santri - Absensi Caberawit')
@section('header', 'Manajemen Data Santri')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="p-5 lg:p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-500">
                <i class="fas fa-list-ul"></i>
            </div>
            Daftar Santri
        </h3>
        
        <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
            <form action="{{ route('santris.index') }}" method="GET" class="flex w-full sm:w-auto relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama/NIS..." class="w-full sm:w-56 rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 pl-10 pr-4 py-2 border text-sm transition-all">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <button type="submit" class="hidden">Search</button>
            </form>
            <a href="{{ route('santris.create') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all shadow-sm shadow-emerald-500/20 text-center whitespace-nowrap flex items-center justify-center gap-2 active:scale-95">
                <i class="fas fa-plus"></i> Tambah Santri
            </a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="py-3 px-6 font-semibold">No</th>
                    <th class="py-3 px-6 font-semibold">NIS</th>
                    <th class="py-3 px-6 font-semibold">Nama</th>
                    <th class="py-3 px-6 font-semibold text-center">L/P</th>
                    <th class="py-3 px-6 font-semibold">Kelas</th>
                    <th class="py-3 px-6 font-semibold">Status</th>
                    <th class="py-3 px-6 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-slate-100">
                @forelse($santris as $index => $santri)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="py-4 px-6 text-slate-500">{{ $santris->firstItem() + $index }}</td>
                    <td class="py-4 px-6 font-medium text-slate-600">{{ $santri->nis }}</td>
                    <td class="py-4 px-6 font-bold text-slate-800">{{ $santri->nama }}</td>
                    <td class="py-4 px-6 text-center">
                        @if($santri->gender == 'santriwan')
                            <span class="w-8 h-8 rounded-full bg-cyan-50 text-cyan-600 inline-flex items-center justify-center font-bold text-xs" title="Laki-laki">L</span>
                        @else
                            <span class="w-8 h-8 rounded-full bg-pink-50 text-pink-600 inline-flex items-center justify-center font-bold text-xs" title="Perempuan">P</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-slate-600 font-medium">{{ $santri->kelas }}</td>
                    <td class="py-4 px-6">
                        @if($santri->status == 'aktif')
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold border border-emerald-100">Aktif</span>
                        @else
                            <span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-lg text-xs font-bold border border-rose-100">Non Aktif</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('santris.edit', $santri->id) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form action="{{ route('santris.destroy', $santri->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data santri ini? Semua data absensinya juga akan terhapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 px-6 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <i class="fas fa-folder-open text-3xl text-slate-300"></i>
                            <p>Belum ada data santri yang ditemukan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($santris->hasPages())
    <div class="p-4 border-t border-slate-100 bg-slate-50/50">
        {{ $santris->links() }}
    </div>
    @endif
</div>
@endsection
