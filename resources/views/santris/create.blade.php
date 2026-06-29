@extends('layouts.app')

@section('title', 'Tambah Santri - Absensi Caberawit')
@section('header', 'Tambah Data Santri')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8 max-w-2xl mx-auto mb-8">
    <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-500 text-lg">
            <i class="fas fa-user-plus"></i>
        </div>
        <div>
            <h3 class="text-lg font-bold text-slate-800">Informasi Santri Baru</h3>
            <p class="text-sm text-slate-500">Lengkapi formulir di bawah ini untuk menambahkan data santri.</p>
        </div>
    </div>

    <form action="{{ route('santris.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label for="nis" class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor Induk Santri (NIS)</label>
                <input type="text" name="nis" id="nis" value="{{ old('nis') }}" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" required placeholder="Contoh: 2026001">
                @error('nis') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" required placeholder="Masukkan nama lengkap">
                @error('nama') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label for="gender" class="block text-sm font-semibold text-slate-700 mb-1.5">Jenis Kelamin</label>
                <div class="relative">
                    <select name="gender" id="gender" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all appearance-none bg-white" required>
                        <option value="">-- Pilih --</option>
                        <option value="santriwan" {{ old('gender') == 'santriwan' ? 'selected' : '' }}>Laki-laki (Santriwan)</option>
                        <option value="santriwati" {{ old('gender') == 'santriwati' ? 'selected' : '' }}>Perempuan (Santriwati)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
                @error('gender') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="kelas" class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas/Kelompok</label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas') }}" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" required placeholder="Contoh: Kelas 1, Cabe Rawit A">
                @error('kelas') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">Status Aktif</label>
                <div class="relative">
                    <select name="status" id="status" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all appearance-none bg-white" required>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="non_aktif" {{ old('status') == 'non_aktif' ? 'selected' : '' }}>Non Aktif</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
                @error('status') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-1.5">No HP/WA (Opsional)</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2.5 border text-sm transition-all" placeholder="08xxxxxxxxxx">
                @error('no_hp') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-8">
            <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat (Opsional)</label>
            <textarea name="alamat" id="alamat" rows="3" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-3 border text-sm transition-all" placeholder="Alamat lengkap tempat tinggal">{{ old('alamat') }}</textarea>
            @error('alamat') <span class="text-rose-500 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-slate-100">
            <a href="{{ route('santris.index') }}" class="px-6 py-2.5 border border-slate-200 shadow-sm text-sm font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all text-center">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 border border-transparent shadow-sm shadow-emerald-500/20 text-sm font-semibold rounded-xl text-white bg-emerald-500 hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all text-center active:scale-95">
                <i class="fas fa-save mr-2"></i> Simpan Data Santri
            </button>
        </div>
    </form>
</div>
@endsection
