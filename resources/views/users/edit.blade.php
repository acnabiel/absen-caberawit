@extends('layouts.app')

@section('title', 'Edit Pengurus - Absensi Caberawit')
@section('header', 'Edit Akun Pengurus')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8 max-w-2xl mx-auto mb-8">
    <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500 text-lg">
            <i class="fas fa-user-edit"></i>
        </div>
        <div>
            <h3 class="text-lg font-bold text-slate-800">Perbarui Akun Pengurus</h3>
            <p class="text-sm text-slate-500">Perbarui informasi akun untuk {{ $user->name }}.</p>
        </div>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-5">
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" required>
            @error('name') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-5">
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" required>
            @error('email') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-5">
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password Baru (Opsional)</label>
            <input type="password" name="password" id="password" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" placeholder="Biarkan kosong jika tidak diubah">
            @error('password') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-8">
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" placeholder="Ulangi password baru">
        </div>

        <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-slate-100">
            <a href="{{ route('users.index') }}" class="px-6 py-2.5 border border-slate-200 shadow-sm text-sm font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all text-center">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 border border-transparent shadow-sm shadow-emerald-500/20 text-sm font-semibold rounded-xl text-white bg-emerald-500 hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all text-center active:scale-95">
                <i class="fas fa-save mr-2"></i> Perbarui Pengurus
            </button>
        </div>
    </form>
</div>
@endsection
