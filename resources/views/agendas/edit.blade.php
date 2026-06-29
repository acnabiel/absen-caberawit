@extends('layouts.app')

@section('title', 'Edit Agenda')
@section('header', 'Edit Agenda')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Form Edit Agenda</h3>
                <p class="text-slate-500 text-sm mt-1">Ubah informasi detail untuk agenda ini.</p>
            </div>
            @if($agenda->media_path)
                <div class="flex items-center gap-2 px-3 py-1.5 bg-emerald-50 rounded-lg text-emerald-600 text-xs font-medium border border-emerald-100">
                    <i class="fas {{ $agenda->media_type == 'video' ? 'fa-video' : 'fa-image' }}"></i>
                    Memiliki Media
                </div>
            @endif
        </div>

        <form action="{{ route('agendas.update', $agenda->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul Agenda <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" id="title" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors" value="{{ old('title', $agenda->title) }}" required>
                    @error('title') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors">{{ old('description', $agenda->description) }}</textarea>
                    @error('description') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="type_label" class="block text-sm font-medium text-slate-700 mb-1">Tipe Jadwal</label>
                        <select name="type_label" id="type_label" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors">
                            <option value="SETIAP" {{ old('type_label', $agenda->type_label) == 'SETIAP' ? 'selected' : '' }}>SETIAP (Hari)</option>
                            <option value="TGL" {{ old('type_label', $agenda->type_label) == 'TGL' ? 'selected' : '' }}>TGL (Tanggal)</option>
                            <option value="BULAN" {{ old('type_label', $agenda->type_label) == 'BULAN' ? 'selected' : '' }}>BULAN (Bulanan)</option>
                        </select>
                        @error('type_label') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="type_value" class="block text-sm font-medium text-slate-700 mb-1">Nilai Jadwal</label>
                        <input type="text" name="type_value" id="type_value" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors" value="{{ old('type_value', $agenda->type_value) }}" placeholder="Contoh: SENIN atau 15">
                        @error('type_value') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                        <select name="status" id="status" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors">
                            <option value="Rutin" {{ old('status', $agenda->status) == 'Rutin' ? 'selected' : '' }}>Rutin</option>
                            <option value="Spesial" {{ old('status', $agenda->status) == 'Spesial' ? 'selected' : '' }}>Spesial</option>
                        </select>
                        @error('status') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="time" class="block text-sm font-medium text-slate-700 mb-1">Waktu / Jam</label>
                        <input type="text" name="time" id="time" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors" value="{{ old('time', $agenda->time) }}" placeholder="Contoh: 15:30 - 17:00 WIB">
                        @error('time') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="media" class="block text-sm font-medium text-slate-700 mb-1">Ganti Media Dokumentasi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    
                    @if($agenda->media_path)
                        <div class="mb-3">
                            <p class="text-xs text-slate-500 mb-2">Media Saat Ini:</p>
                            @if($agenda->media_type == 'image')
                                <img src="{{ Storage::url($agenda->media_path) }}" alt="Agenda Media" class="h-32 object-cover rounded-lg border border-slate-200">
                            @elseif($agenda->media_type == 'video')
                                <video src="{{ Storage::url($agenda->media_path) }}" class="h-32 rounded-lg border border-slate-200" controls></video>
                            @endif
                        </div>
                    @endif

                    <input type="file" name="media" id="media" accept="image/*,video/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-colors border border-slate-300 rounded-xl p-1 cursor-pointer">
                    <p class="text-xs text-slate-500 mt-2"><i class="fas fa-info-circle mr-1"></i> Jika dikosongkan, media sebelumnya (jika ada) tidak akan dihapus.</p>
                    @error('media') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-8 flex gap-3 justify-end pt-5 border-t border-slate-100">
                <a href="{{ route('agendas.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-600 font-medium hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white font-medium hover:bg-emerald-600 transition-colors shadow-sm shadow-emerald-500/30">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
