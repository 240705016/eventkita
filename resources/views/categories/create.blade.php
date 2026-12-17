@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-sm font-semibold text-blue-600 mb-1">
            MANAJEMEN DATA
        </p>
        <h1 class="text-2xl font-bold text-slate-800">
            Tambah Kategori
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Tambahkan kategori baru untuk mengelompokkan kegiatan workshop.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#193B68] flex items-center justify-center">
                <i class="fas fa-folder-plus text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Informasi Kategori</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Lengkapi informasi kategori di bawah ini.
                </p>
            </div>
        </div>

        <form action="{{ route('categories.store') }}" method="POST" class="p-6">
            @csrf

            {{-- Nama Kategori --}}
            <div class="mb-6">
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Kategori <span class="text-rose-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    maxlength="100"
                    placeholder="Contoh: Teknologi Informasi"
                    class="w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                    required
                >

                <p class="text-xs text-slate-400 mt-2">
                    Masukkan nama kategori yang mudah dikenali.
                </p>

                @error('name')
                    <p class="text-sm text-rose-600 mt-2">
                        <i class="fas fa-circle-exclamation mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-7">
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="500"
                    placeholder="Jelaskan secara singkat mengenai kategori ini..."
                    class="w-full rounded-xl border {{ $errors->has('description') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition resize-y"
                >{{ old('description') }}</textarea>

                <p class="text-xs text-slate-400 mt-2">
                    Deskripsi bersifat opsional. Maksimal 500 karakter.
                </p>

                @error('description')
                    <p class="text-sm text-rose-600 mt-2">
                        <i class="fas fa-circle-exclamation mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-slate-100 pt-5">

                <a href="{{ route('categories.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold shadow-md transition">
                    <i class="fas fa-save"></i>
                    Simpan Kategori
                </button>

            </div>
        </form>
    </div>

    {{-- Informasi --}}
    <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl p-4">
        <i class="fas fa-circle-info text-blue-600 mt-0.5"></i>
        <p class="text-xs text-blue-800 leading-relaxed">
            Pastikan nama kategori belum pernah digunakan. Setiap kategori dapat digunakan untuk mengelompokkan beberapa workshop.
        </p>
    </div>

</div>
@endsection