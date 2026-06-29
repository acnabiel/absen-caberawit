@extends('layouts.app')

@section('title', 'Manajemen Agenda')
@section('header', 'Data Agenda')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4">
        <h3 class="text-lg font-bold text-slate-800">Daftar Agenda</h3>
        <a href="{{ route('agendas.create') }}" class="px-4 py-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-colors flex items-center gap-2 text-sm font-medium">
            <i class="fas fa-plus"></i> Tambah Agenda
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="p-4 font-medium">Judul Agenda</th>
                    <th class="p-4 font-medium">Jadwal</th>
                    <th class="p-4 font-medium">Waktu</th>
                    <th class="p-4 font-medium">Status</th>
                    <th class="p-4 font-medium">Media</th>
                    <th class="p-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($agendas as $agenda)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4 font-medium text-slate-800">
                        {{ $agenda->title }}
                        <div class="text-xs text-slate-500 font-normal mt-0.5 truncate max-w-xs">{{ $agenda->description }}</div>
                    </td>
                    <td class="p-4 text-slate-600">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-medium border border-slate-200">
                            {{ $agenda->type_label }} {{ $agenda->type_value }}
                        </span>
                    </td>
                    <td class="p-4 text-slate-600">
                        <i class="far fa-clock text-slate-400 mr-1"></i> {{ $agenda->time ?: '-' }}
                    </td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ strtolower($agenda->status) == 'rutin' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $agenda->status ?: '-' }}
                        </span>
                    </td>
                    <td class="p-4">
                        @if($agenda->media_path)
                            <a href="{{ Storage::url($agenda->media_path) }}" target="_blank" class="text-emerald-500 hover:text-emerald-600 text-xs flex items-center gap-1">
                                <i class="fas {{ $agenda->media_type == 'video' ? 'fa-video' : 'fa-image' }}"></i> Lihat Media
                            </a>
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="p-4 flex justify-end gap-2">
                        <a href="{{ route('agendas.edit', $agenda->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center hover:bg-amber-100 transition-colors" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('agendas.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-100 transition-colors" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-400 text-2xl">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <p>Belum ada data agenda.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-slate-200">
        {{ $agendas->links() }}
    </div>
</div>
@endsection
