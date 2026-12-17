@extends('layouts.app')

@section('title', 'Kategori Workshop')

@section('content')
<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-600 mb-1">
                MANAJEMEN DATA
            </p>
            <h1 class="text-2xl font-bold text-slate-800">
                Kategori Workshop
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola dan kelompokkan workshop berdasarkan kategori kegiatan.
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#142B49] hover:bg-[#1D3B61] text-white text-sm font-semibold shadow-md transition">
            <i class="fas fa-plus"></i>
            Tambah Kategori
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Kategori</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $categories->total() }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Kategori terdaftar
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Workshop</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $categories->sum('workshops_count') }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Workshop pada kategori di halaman ini
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <i class="fas fa-calendar-check text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Kategori --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">
                Daftar Kategori
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Informasi seluruh kategori workshop yang tersedia.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-center">Jumlah Workshop</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                    <span class="font-semibold text-slate-800">
                                        {{ $category->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-500 max-w-xs">
                                {{ $category->description ?: 'Belum ada deskripsi' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ $category->workshops_count }} Workshop
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition"
                                       title="Edit kategori">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition"
                                                title="Hapus kategori">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <i class="fas fa-folder-open text-2xl"></i>
                                    </div>
                                    <h3 class="font-semibold text-slate-700">
                                        Belum Ada Kategori
                                    </h3>
                                    <p class="text-sm text-slate-400 mt-1">
                                        Tambahkan kategori pertama untuk mengelompokkan workshop.
                                    </p>
                                    <a href="{{ route('categories.create') }}"
                                       class="mt-4 px-4 py-2 rounded-lg bg-[#142B49] text-white text-sm font-semibold hover:bg-[#1D3B61] transition">
                                        Tambah Kategori
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $categories->links() }}
            </div>
        @endif

    </div>
</div>
@endsection