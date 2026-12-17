@extends('layouts.app')

@section('title', 'Daftar Peserta')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN DATA
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Peserta
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi peserta yang mengikuti kegiatan EventKita.
            </p>
        </div>

        <a href="{{ route('participants.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold shadow-md transition">
            <i class="fas fa-user-plus"></i>
            Tambah Peserta
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Peserta</p>
                <h3 class="text-2xl font-bold text-slate-800">
                    {{ $participants->total() }}
                </h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                <i class="fas fa-clipboard-list text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Pendaftaran</p>
                <h3 class="text-2xl font-bold text-slate-800">
                    {{ $participants->sum('registrations_count') }}
                </h3>
                <p class="text-xs text-slate-400">Pada halaman ini</p>
            </div>
        </div>

    </div>

    {{-- Tabel Peserta --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Seluruh Peserta</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Informasi peserta yang terdaftar dalam sistem.
                </p>
            </div>
            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-3 py-2 rounded-lg">
                {{ $participants->count() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[850px]">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Peserta</th>
                        <th class="px-6 py-4">Kode Peserta</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4 text-center">Pendaftaran</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($participants as $participant)
                        <tr class="hover:bg-slate-50/80 transition">

                            {{-- Nama dan Avatar --}}
                            <td class="px-6 py-4">
                                <a href="{{ route('participants.show', $participant) }}"
                                   class="flex items-center gap-3 group">

                                    <div class="w-10 h-10 rounded-xl bg-[#193B68] text-white flex items-center justify-center font-bold text-sm shrink-0">
                                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800 group-hover:text-blue-700 transition">
                                            {{ $participant->name }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            Lihat detail peserta
                                        </p>
                                    </div>
                                </a>
                            </td>

                            {{-- Kode --}}
                            <td class="px-6 py-4">
                                <span class="font-mono text-xs font-semibold bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg">
                                    {{ $participant->participant_code }}
                                </span>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-slate-600">
                                {{ $participant->email }}
                            </td>

                            {{-- Tipe --}}
                            <td class="px-6 py-4">
                                @if ($participant->type === 'mahasiswa')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                        <i class="fas fa-graduation-cap"></i>
                                        Mahasiswa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-purple-50 text-purple-700 text-xs font-semibold">
                                        <i class="fas fa-user"></i>
                                        Umum
                                    </span>
                                @endif
                            </td>

                            {{-- Jumlah Pendaftaran --}}
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-9 h-9 rounded-lg bg-slate-100 text-slate-700 font-bold">
                                    {{ $participant->registrations_count }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('participants.show', $participant) }}"
                                       title="Detail"
                                       class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 flex items-center justify-center transition">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>

                                    <a href="{{ route('participants.edit', $participant) }}"
                                       title="Edit"
                                       class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 flex items-center justify-center transition">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>

                                    <form action="{{ route('participants.destroy', $participant) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Hapus"
                                                class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                                <h3 class="font-bold text-slate-700">
                                    Belum Ada Peserta
                                </h3>
                                <p class="text-sm text-slate-400 mt-1">
                                    Tambahkan peserta untuk mulai mengelola data pendaftaran.
                                </p>
                                <a href="{{ route('participants.create') }}"
                                   class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-blue-700 hover:underline">
                                    <i class="fas fa-plus"></i>
                                    Tambah Peserta
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($participants->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $participants->links() }}
            </div>
        @endif

    </div>

</div>
@endsection