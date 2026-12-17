@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN KEGIATAN
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Pendaftaran
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola data pendaftaran peserta pada berbagai workshop.
            </p>
        </div>

        <a href="{{ route('registrations.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#193B68] hover:bg-[#142B49] text-white text-sm font-semibold shadow-lg shadow-blue-900/10 transition">
            <i class="fas fa-plus"></i>
            Pendaftaran Baru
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

    {{-- Ringkasan --}}
    @php
        $totalWorkshops = $registrations->sum(function ($registration) {
            return $registration->workshops->count();
        });

        $totalParticipants = $registrations->pluck('participant_id')->unique()->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Pendaftaran</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $registrations->total() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Peserta Terdaftar</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $totalParticipants }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Workshop Terdaftar</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $totalWorkshops }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-book-open text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Pendaftaran --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800">
                    Daftar Pendaftaran
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Informasi transaksi pendaftaran workshop peserta.
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#193B68] flex items-center justify-center">
                <i class="fas fa-list-ul"></i>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[750px]">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Kode Pendaftaran</th>
                        <th class="px-6 py-4">Peserta</th>
                        <th class="px-6 py-4">Tanggal Daftar</th>
                        <th class="px-6 py-4">Workshop</th>
                        <th class="px-6 py-4">Jumlah</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($registrations as $registration)

                        <tr class="hover:bg-slate-50/80 transition">

                            <td class="px-6 py-4">
                                <span class="font-mono text-xs font-bold text-[#193B68] bg-blue-50 px-3 py-2 rounded-lg">
                                    REG-{{ str_pad($registration->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#193B68] text-white flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($registration->participant->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $registration->participant->name }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ $registration->participant->participant_code }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                <i class="far fa-calendar text-slate-400 mr-1"></i>
                                {{ $registration->registration_date->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="space-y-2">
                                    @forelse ($registration->workshops as $workshop)
                                        <div class="flex items-start gap-2">
                                            <i class="fas fa-bookmark text-blue-500 text-xs mt-1"></i>
                                            <span class="text-slate-700 text-xs font-medium">
                                                {{ $workshop->title }}
                                            </span>
                                        </div>
                                    @empty
                                        <span class="text-xs text-slate-400">
                                            Tidak ada workshop
                                        </span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                    {{ $registration->workshops->count() }} Workshop
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('registrations.show', $registration) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-clipboard-list text-2xl"></i>
                                </div>
                                <h3 class="font-bold text-slate-700">
                                    Belum Ada Pendaftaran
                                </h3>
                                <p class="text-sm text-slate-400 mt-1 mb-4">
                                    Data pendaftaran peserta akan muncul di halaman ini.
                                </p>
                                <a href="{{ route('registrations.create') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#193B68] text-white text-xs font-semibold">
                                    <i class="fas fa-plus"></i>
                                    Buat Pendaftaran
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100">
            {{ $registrations->links() }}
        </div>

    </div>

</div>
@endsection