@extends('layouts.app')

@section('title', 'Pendaftaran Baru')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN KEGIATAN
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Pendaftaran Workshop
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Daftarkan peserta ke satu atau beberapa workshop sekaligus.
            </p>
        </div>

        <a href="{{ route('registrations.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- Informasi --}}
    <div class="bg-gradient-to-r from-[#142B49] to-[#3568B8] rounded-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute -right-8 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-white/5"></div>

        <div class="relative flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                <i class="fas fa-clipboard-check text-xl"></i>
            </div>
            <div>
                <h2 class="font-bold text-lg">
                    Formulir Pendaftaran
                </h2>
                <p class="text-sm text-blue-100 mt-1 leading-relaxed">
                    Lengkapi informasi peserta, tentukan tanggal pendaftaran,
                    kemudian pilih workshop yang ingin diikuti.
                    Kuota workshop akan diperbarui secara otomatis setelah pendaftaran berhasil.
                </p>
            </div>
        </div>
    </div>

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
            <i class="fas fa-circle-exclamation text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
            <p class="text-sm font-semibold mb-2">
                Periksa kembali data yang dimasukkan.
            </p>
            <ul class="list-disc pl-5 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('registrations.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Informasi Peserta --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#193B68] flex items-center justify-center">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800">
                        Informasi Peserta
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Tentukan peserta yang akan didaftarkan.
                    </p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Pilih Peserta <span class="text-rose-500">*</span>
                    </label>

                    <select name="participant_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                        <option value="">-- Pilih Peserta --</option>

                        @foreach ($participants as $p)
                            <option value="{{ $p->id }}"
                                @selected(old('participant_id') == $p->id)>
                                {{ $p->participant_code }} - {{ $p->name }}
                                ({{ ucfirst($p->type) }})
                            </option>
                        @endforeach
                    </select>

                    @error('participant_id')
                        <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Pendaftaran <span class="text-rose-500">*</span>
                    </label>

                    <input type="date" name="registration_date"
                        value="{{ old('registration_date', now()->toDateString()) }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                    @error('registration_date')
                        <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Pilihan Workshop --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800">
                            Pilih Workshop
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Kamu dapat memilih lebih dari satu workshop.
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-2 text-xs text-blue-700 bg-blue-50 rounded-lg px-4 py-3">
                    <i class="fas fa-circle-info"></i>
                    <span>Centang workshop yang ingin diikuti peserta.</span>
                </div>
            </div>

            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    @forelse ($workshops as $ws)

                        <label class="relative flex gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-400 hover:bg-blue-50/40 cursor-pointer transition">

                            <input type="checkbox"
                                name="workshop_ids[]"
                                value="{{ $ws->id }}"
                                @checked(in_array($ws->id, old('workshop_ids', [])))
                                class="w-5 h-5 mt-1 rounded border-slate-300 text-[#193B68] focus:ring-blue-500 shrink-0">

                            <div class="min-w-0 flex-1">

                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-sm text-slate-800 leading-relaxed">
                                        {{ $ws->title }}
                                    </h3>
                                    <span class="shrink-0 text-[10px] font-semibold px-2 py-1 rounded-md bg-blue-50 text-blue-700">
                                        {{ $ws->code }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500 mt-2">
                                    <i class="fas fa-layer-group mr-1 text-slate-400"></i>
                                    {{ $ws->category->name }}
                                </p>

                                <p class="text-xs text-slate-500 mt-2">
                                    <i class="fas fa-user-tie mr-1 text-slate-400"></i>
                                    {{ $ws->speaker }}
                                </p>

                                <div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 border-t border-slate-100">

                                    <span class="text-xs text-slate-500">
                                        <i class="far fa-calendar mr-1"></i>
                                        {{ $ws->event_date->format('d M Y') }}
                                    </span>

                                    <span class="text-xs font-semibold {{ $ws->quota <= 5 ? 'text-amber-600' : 'text-emerald-600' }}">
                                        <i class="fas fa-users mr-1"></i>
                                        Sisa Kuota: {{ $ws->quota }}
                                    </span>

                                </div>

                            </div>

                        </label>

                    @empty

                        <div class="md:col-span-2 text-center py-12">
                            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-calendar-xmark text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-slate-700">
                                Belum Ada Workshop Tersedia
                            </h3>
                            <p class="text-sm text-slate-400 mt-1">
                                Semua workshop sudah penuh atau belum tersedia.
                            </p>
                        </div>

                    @endforelse

                </div>

                @error('workshop_ids')
                    <p class="text-rose-500 text-xs mt-4">{{ $message }}</p>
                @enderror

                @error('workshop_ids.*')
                    <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>
        </div>

        {{-- Catatan --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-note-sticky"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800">
                        Catatan Pendaftaran
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Tambahkan informasi tambahan jika diperlukan.
                    </p>
                </div>
            </div>

            <div class="p-6">
                <textarea name="notes" rows="4" maxlength="500"
                    placeholder="Masukkan catatan tambahan (opsional)..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none resize-y">{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                @enderror

                <p class="text-xs text-slate-400 mt-2">
                    Maksimal 500 karakter.
                </p>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
            <a href="{{ route('registrations.index') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                Batal
            </a>

            <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#193B68] hover:bg-[#142B49] text-white text-sm font-semibold shadow-lg shadow-blue-900/10 transition">
                <i class="fas fa-check-circle"></i>
                Simpan Pendaftaran
            </button>
        </div>

    </form>

</div>
@endsection