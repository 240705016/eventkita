@extends('layouts.app')

@section('title', 'Tambah Peserta')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-sm font-semibold text-blue-600 mb-1">
            MANAJEMEN DATA
        </p>
        <h1 class="text-2xl font-bold text-slate-800">
            Tambah Peserta
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Daftarkan peserta baru untuk mengikuti kegiatan dan workshop EventKita.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#193B68] flex items-center justify-center">
                <i class="fas fa-user-plus text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Informasi Peserta</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Lengkapi identitas peserta dengan benar.
                </p>
            </div>
        </div>

        <form action="{{ route('participants.store') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Kode Peserta --}}
                <div>
                    <label for="participant_code" class="block text-sm font-semibold text-slate-700 mb-2">
                        Kode Peserta <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="participant_code"
                        name="participant_code"
                        value="{{ old('participant_code') }}"
                        maxlength="30"
                        placeholder="Contoh: PST-007"
                        required
                        class="w-full rounded-xl border {{ $errors->has('participant_code') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('participant_code')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        maxlength="150"
                        placeholder="Masukkan nama lengkap"
                        required
                        class="w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('name')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="150"
                        placeholder="contoh@email.com"
                        required
                        class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('email')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor Telepon --}}
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="20"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border {{ $errors->has('phone') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                    @error('phone')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tipe Peserta --}}
                <div class="md:col-span-2">
                    <label for="type" class="block text-sm font-semibold text-slate-700 mb-2">
                        Tipe Peserta <span class="text-rose-500">*</span>
                    </label>

                    <select
                        id="type"
                        name="type"
                        required
                        class="w-full rounded-xl border {{ $errors->has('type') ? 'border-rose-400' : 'border-slate-300' }} px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">

                        <option value="mahasiswa" @selected(old('type', 'mahasiswa') == 'mahasiswa')>
                            Mahasiswa
                        </option>

                        <option value="umum" @selected(old('type') == 'umum')>
                            Umum
                        </option>
                    </select>

                    @error('type')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-slate-100 pt-6 mt-7">

                <a href="{{ route('participants.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold shadow-md transition">
                    <i class="fas fa-save"></i>
                    Simpan Peserta
                </button>

            </div>
        </form>
    </div>

    {{-- Informasi --}}
    <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl p-4">
        <i class="fas fa-circle-info text-blue-600 mt-0.5"></i>
        <p class="text-xs text-blue-800 leading-relaxed">
            Kode peserta dan alamat email harus unik. Nomor telepon bersifat opsional. Pilih tipe peserta sesuai identitas pendaftar.
        </p>
    </div>

</div>
@endsection