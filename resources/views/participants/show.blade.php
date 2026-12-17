@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN DATA
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Detail Peserta
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Informasi profil dan riwayat pelatihan peserta EventKita.
            </p>
        </div>

        <a href="{{ route('participants.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- Profil Peserta --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="h-28 bg-gradient-to-r from-[#142B49] via-[#193B68] to-[#3568B8] relative">
            <div class="absolute inset-0 opacity-10"
                 style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;">
            </div>
        </div>

        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-10 relative">

                <div class="w-20 h-20 rounded-2xl border-4 border-white bg-[#193B68] text-white flex items-center justify-center text-3xl font-bold shadow-md">
                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                </div>

                <div class="flex-1 pt-2 sm:pt-0">
                    <h2 class="text-xl font-bold text-slate-800">
                        {{ $participant->name }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $participant->participant_code }}
                    </p>
                </div>

                <a href="{{ route('participants.edit', $participant) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-sm font-semibold transition">
                    <i class="fas fa-pen"></i>
                    Edit Profil
                </a>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-7">

                <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-400">Email</p>
                        <p class="text-sm font-semibold text-slate-700 truncate">
                            {{ $participant->email }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50">
                    <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-400">Nomor Telepon</p>
                        <p class="text-sm font-semibold text-slate-700">
                            {{ $participant->phone ?: 'Belum diisi' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-400">Tipe Peserta</p>
                        <p class="text-sm font-semibold text-slate-700">
                            {{ ucfirst($participant->type) }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Ringkasan Aktivitas --}}
    @php
        $totalRegistrations = $participant->registrations->count();
        $totalWorkshops = $participant->registrations->sum(function ($reg) {
            return $reg->workshops->count();
        });
        $totalPassed = $participant->registrations->sum(function ($reg) {
            return $reg->workshops->where('pivot.attendance_status', 'lulus')->count();
        });
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Pendaftaran</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $totalRegistrations }}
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
                    <p class="text-sm text-slate-500">Workshop Diikuti</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $totalWorkshops }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <i class="fas fa-book-open text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Workshop Lulus</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $totalPassed }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-award text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Riwayat Pelatihan --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#193B68] flex items-center justify-center">
                <i class="fas fa-clock-rotate-left text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">
                    Riwayat Pelatihan
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Daftar workshop yang pernah didaftarkan peserta.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[650px]">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4">ID Transaksi</th>
                        <th class="px-6 py-4">Tanggal Daftar</th>
                        <th class="px-6 py-4">Workshop</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($participant->registrations as $reg)

                        @foreach ($reg->workshops as $ws)
                            <tr class="hover:bg-slate-50/80 transition">

                                <td class="px-6 py-4">
                                    <span class="font-mono text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg">
                                        #REG-{{ str_pad($reg->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $reg->registration_date->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $ws->title }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $ws->code }}
                                    </p>
                                </td>

                                <td class="px-6 py-4">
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

                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusStyle }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                            </tr>
                        @endforeach

                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-book-open text-2xl"></i>
                                </div>
                                <h3 class="font-bold text-slate-700">
                                    Belum Ada Riwayat Pelatihan
                                </h3>
                                <p class="text-sm text-slate-400 mt-1">
                                    Peserta ini belum mengikuti workshop apa pun.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection