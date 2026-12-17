@extends('layouts.app')

@section('title', 'Daftar Workshop')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN KEGIATAN
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Daftar Workshop
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi workshop dan pelatihan kegiatan kampus.
            </p>
        </div>

        <a href="{{ route('workshops.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold shadow-md transition">
            <i class="fas fa-plus"></i>
            Tambah Workshop
        </a>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Workshop</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $workshops->total() }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Workshop terdaftar</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <i class="fas fa-calendar-days text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Kuota Tersedia</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $workshops->sum('quota') }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Sisa kuota halaman ini</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Workshop Penuh</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $workshops->where('quota', 0)->count() }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Pada halaman ini</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i class="fas fa-calendar-xmark text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Filter dan Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <form action="{{ route('workshops.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <div class="md:col-span-2 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul workshop atau nama pemateri..."
                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                >
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <select name="category_id"
                        class="flex-1 min-w-0 px-4 py-3 rounded-xl border border-slate-300 text-sm text-slate-600 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold transition">
                    Cari
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel Workshop --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Informasi Workshop</h2>
            <p class="text-xs text-slate-500 mt-1">
                Daftar workshop dan informasi kuota peserta.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Workshop</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Pemateri</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4 text-center">Sisa Kuota</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($workshops as $ws)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4">
                                <span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">
                                    {{ $ws->code }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $ws->title }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $ws->category->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $ws->speaker }}
                            </td>

                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                <i class="far fa-calendar mr-1 text-slate-400"></i>
                                {{ $ws->event_date->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if ($ws->quota > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                        {{ $ws->quota }} tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-xs font-semibold">
                                        Penuh
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('workshops.edit', $ws) }}"
                                       title="Edit workshop"
                                       class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>

                                    <form action="{{ route('workshops.destroy', $ws) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus workshop ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Hapus workshop"
                                                class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <i class="fas fa-calendar-xmark text-2xl"></i>
                                    </div>

                                    <h3 class="font-semibold text-slate-700">
                                        Workshop Tidak Ditemukan
                                    </h3>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Belum ada workshop yang sesuai dengan pencarianmu.
                                    </p>

                                    @if (request()->filled('search') || request()->filled('category_id'))
                                        <a href="{{ route('workshops.index') }}"
                                           class="mt-4 text-sm font-semibold text-blue-700 hover:underline">
                                            Reset pencarian
                                        </a>
                                    @else
                                        <a href="{{ route('workshops.create') }}"
                                           class="mt-4 px-4 py-2 rounded-lg bg-[#142B49] text-white text-sm font-semibold">
                                            Tambah Workshop
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($workshops->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $workshops->links() }}
            </div>
        @endif

    </div>
</div>
@endsection