@extends('layouts.app')

@section('title', 'Data Pengurus - Absensi Caberawit')
@section('header', 'Manajemen Akun Pengurus')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="p-5 lg:p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-500">
                <i class="fas fa-users-cog"></i>
            </div>
            Daftar Pengurus
        </h3>
        <a href="{{ route('users.create') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all shadow-sm shadow-emerald-500/20 w-full sm:w-auto text-center flex items-center justify-center gap-2 active:scale-95">
            <i class="fas fa-plus"></i> Tambah Pengurus
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="py-3 px-6 font-semibold">No</th>
                    <th class="py-3 px-6 font-semibold">Nama</th>
                    <th class="py-3 px-6 font-semibold">Email</th>
                    <th class="py-3 px-6 font-semibold">Terdaftar</th>
                    <th class="py-3 px-6 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-slate-100">
                @forelse($users as $index => $user)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="py-4 px-6 text-slate-500">{{ $users->firstItem() + $index }}</td>
                    <td class="py-4 px-6 font-bold text-slate-800 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-slate-200 to-slate-100 flex items-center justify-center text-slate-500 text-xs font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        {{ $user->name }}
                        @if(auth()->id() === $user->id)
                            <span class="ml-2 px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold border border-blue-100">Anda</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-slate-600">{{ $user->email }}</td>
                    <td class="py-4 px-6 text-slate-500 text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="py-4 px-6 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('users.edit', $user->id) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                            @else
                            <div class="w-8 h-8"></div> <!-- Placeholder to maintain alignment -->
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 px-6 text-center text-slate-500">Belum ada data pengurus.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-4 border-t border-slate-100 bg-slate-50/50">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
