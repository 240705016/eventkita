@extends('layouts.app')

@section('title', 'Edit Workshop')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-sm font-semibold text-blue-600 mb-1">
            MANAJEMEN KEGIATAN
        </p>
        <h1 class="text-2xl font-bold text-slate-800">
            Edit Workshop
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi workshop yang sudah terdaftar di EventKita.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#193B68] flex items-center justify-center">
                <i class="fas fa-pen-to-square text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Informasi Workshop</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Ubah data sesuai informasi kegiatan terbaru.
                </p>
            </div>
        </div>

        <form action="{{ route('workshops.update', $workshop) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Kategori --}}
                <div class="md:col-span-2">
                    <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-2">
                        Kategori Workshop <span class="text-rose-500">*</span>
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="w-full rounded-xl border {{ $errors->has('category_id') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $workshop->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kode Workshop --}}
                <div>
                    <label for="code" class="block text-sm font-semibold text-slate-700 mb-2">
                        Kode Workshop <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $workshop->code) }}"
                        maxlength="30"
                        required
                        class="w-full rounded-xl border {{ $errors->has('code') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('code')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Judul Workshop --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">
                        Judul Workshop <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $workshop->title) }}"
                        maxlength="200"
                        required
                        class="w-full rounded-xl border {{ $errors->has('title') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('title')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pemateri --}}
                <div class="md:col-span-2">
                    <label for="speaker" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Pemateri <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="speaker"
                        name="speaker"
                        value="{{ old('speaker', $workshop->speaker) }}"
                        maxlength="150"
                        required
                        class="w-full rounded-xl border {{ $errors->has('speaker') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('speaker')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div>
                    <label for="event_date" class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Kegiatan <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="event_date"
                        name="event_date"
                        value="{{ old('event_date', $workshop->event_date->format('Y-m-d')) }}"
                        required
                        class="w-full rounded-xl border {{ $errors->has('event_date') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('event_date')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kuota --}}
                <div>
                    <label for="quota" class="block text-sm font-semibold text-slate-700 mb-2">
                        Kuota Peserta <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="quota"
                        name="quota"
                        value="{{ old('quota', $workshop->quota) }}"
                        min="0"
                        required
                        class="w-full rounded-xl border {{ $errors->has('quota') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('quota')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-slate-400 mt-2">
                        Periksa kembali kuota sebelum menyimpan perubahan.
                    </p>
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-slate-100 pt-6 mt-7">

                <a href="{{ route('workshops.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold shadow-md transition">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>

    {{-- Informasi --}}
    <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl p-4">
        <i class="fas fa-circle-info text-blue-600 mt-0.5"></i>
        <p class="text-xs text-blue-800 leading-relaxed">
            Pastikan seluruh informasi workshop sudah benar sebelum menyimpan perubahan.
        </p>
    </div>

</div>
@endsection