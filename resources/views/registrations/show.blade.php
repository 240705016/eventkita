@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN KEGIATAN
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Detail Pendaftaran
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi pendaftaran dan status workshop peserta.
            </p>
        </div>

        <a href="{{ route('registrations.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">
            <i class="fas fa-circle-check text-lg"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
            <i class="fas fa-circle-exclamation text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Informasi Transaksi --}}
    <div class="bg-gradient-to-r from-[#142B49] to-[#3568B8] rounded-2xl p-6 text-white relative overflow-hidden">

        <div class="absolute -right-8 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
        <div class="absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

            <div>
                <p class="text-xs text-blue-200 font-semibold uppercase tracking-wider">
                    Kode Transaksi
                </p>

                <h2 class="text-2xl font-bold mt-2">
                    REG-{{ str_pad($registration->id, 4, '0', STR_PAD_LEFT) }}
                </h2>

                <p class="text-sm text-blue-100 mt-2">
                    <i class="far fa-calendar mr-1"></i>
                    Terdaftar pada {{ $registration->registration_date->format('d M Y') }}
                </p>
            </div>

            <div class="w-16 h-16 rounded-2xl bg-white/15 flex items-center justify-center">
                <i class="fas fa-file-invoice text-3xl"></i>
            </div>

        </div>
    </div>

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
                    Data peserta yang melakukan pendaftaran.
                </p>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <div>
                <p class="text-xs text-slate-400 mb-1">Nama Peserta</p>
                <p class="text-sm font-bold text-slate-800">
                    {{ $registration->participant->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400 mb-1">Kode Peserta</p>
                <p class="text-sm font-semibold text-slate-700">
                    {{ $registration->participant->participant_code }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400 mb-1">Tipe Peserta</p>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                    {{ $registration->participant->type === 'mahasiswa'
                        ? 'bg-blue-50 text-blue-700'
                        : 'bg-purple-50 text-purple-700' }}">
                    {{ ucfirst($registration->participant->type) }}
                </span>
            </div>

            <div>
                <p class="text-xs text-slate-400 mb-1">Email</p>
                <p class="text-sm text-slate-700">
                    {{ $registration->participant->email }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400 mb-1">Nomor Telepon</p>
                <p class="text-sm text-slate-700">
                    {{ $registration->participant->phone ?: 'Belum diisi' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400 mb-1">Jumlah Workshop</p>
                <p class="text-sm font-bold text-[#193B68]">
                    {{ $registration->workshops->count() }} Workshop
                </p>
            </div>

        </div>
    </div>

    {{-- Daftar Workshop --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                <i class="fas fa-book-open"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-800">
                    Workshop yang Didaftarkan
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Perbarui status kehadiran dan kelulusan peserta.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm min-w-[850px]">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Workshop</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status Saat Ini</th>
                        <th class="px-6 py-4">Ubah Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($registration->workshops as $ws)

                        <tr class="hover:bg-slate-50/80 transition">

                            <td class="px-6 py-5">
                                <p class="font-bold text-slate-800">
                                    {{ $ws->title }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $ws->code }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                                    <i class="fas fa-layer-group text-blue-500"></i>
                                    {{ $ws->category->name }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-slate-600 whitespace-nowrap">
                                <i class="far fa-calendar mr-1 text-slate-400"></i>
                                {{ $ws->event_date->format('d M Y') }}
                            </td>

                            <td class="px-6 py-5">

                                @php
                                    $status = $ws->pivot->attendance_status;

                                    $statusStyle = match ($status) {
                                        'terdaftar' => 'bg-blue-50 text-blue-700',
                                        'hadir' => 'bg-amber-50 text-amber-700',
                                        'lulus' => 'bg-emerald-50 text-emerald-700',
                                        'tidak_hadir' => 'bg-rose-50 text-rose-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };

                                    $statusLabel = match ($status) {
                                        'tidak_hadir' => 'Tidak Hadir',
                                        default => ucfirst($status),
                                    };
                                @endphp

                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusStyle }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ $statusLabel }}
                                </span>

                            </td>

                            <td class="px-6 py-5">

                                <form action="{{ route('registrations.updateStatus', [$registration, $ws]) }}"
                                      method="POST"
                                      class="flex items-center gap-2">

                                    @csrf
                                    @method('PATCH')

                                    <select name="attendance_status"
                                        class="rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                                        @foreach (['terdaftar', 'hadir', 'lulus', 'tidak_hadir'] as $st)
                                            <option value="{{ $st }}"
                                                @selected($ws->pivot->attendance_status === $st)>
                                                {{ $st === 'tidak_hadir' ? 'Tidak Hadir' : ucfirst($st) }}
                                            </option>
                                        @endforeach

                                    </select>

                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#193B68] hover:bg-[#142B49] text-white text-xs font-semibold transition">
                                        <i class="fas fa-save"></i>
                                        Simpan
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-book-open text-2xl"></i>
                                </div>

                                <h3 class="font-bold text-slate-700">
                                    Belum Ada Workshop
                                </h3>

                                <p class="text-sm text-slate-400 mt-1">
                                    Belum ada workshop dalam transaksi pendaftaran ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Informasi Status --}}
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5">
        <div class="flex items-start gap-3">
            <i class="fas fa-circle-info text-blue-600 mt-1"></i>
            <div>
                <h3 class="text-sm font-bold text-blue-900">
                    Informasi Status Workshop
                </h3>
                <p class="text-xs text-blue-800 mt-2 leading-relaxed">
                    Status Terdaftar menunjukkan peserta sudah terdaftar.
                    Status Hadir menunjukkan peserta mengikuti kegiatan.
                    Status Lulus menunjukkan peserta dinyatakan lulus,
                    sedangkan Tidak Hadir menunjukkan peserta tidak mengikuti kegiatan.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection