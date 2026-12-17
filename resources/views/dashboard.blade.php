@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Welcome Section -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#142B49] via-[#1D416D] to-[#3568B8] p-6 md:p-8 mb-8 shadow-lg">
    <div class="relative z-10 max-w-2xl">
        <p class="text-blue-200 text-sm mb-2">
            <h1 class="text-2xl font-bold text-white">
                Selamat Datang, {{ auth()->user()->name }}!
            </h1>
        </p>

        <h1 class="text-2xl md:text-3xl font-extrabold text-white mb-3">
            Dashboard EventKita
        </h1>

        <p class="text-blue-100 text-sm leading-relaxed mb-6">
            Kelola workshop, peserta, kategori, dan pendaftaran kegiatan kampus
            dengan lebih mudah melalui satu platform.
        </p>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('registrations.create') }}"
               class="inline-flex items-center gap-2 bg-white text-[#193B68] px-5 py-3 rounded-xl text-sm font-bold hover:bg-blue-50 transition shadow">
                <i class="fa-solid fa-plus"></i>
                Buat Pendaftaran
            </a>

            <a href="{{ route('workshops.index') }}"
               class="inline-flex items-center gap-2 bg-white/10 border border-white/30 text-white px-5 py-3 rounded-xl text-sm font-semibold hover:bg-white/20 transition">
                <i class="fa-solid fa-calendar-days"></i>
                Lihat Workshop
            </a>
        </div>
    </div>

    <div class="absolute -right-10 -bottom-20 w-72 h-72 rounded-full border-[35px] border-white/5"></div>
    <div class="absolute right-16 -top-20 w-48 h-48 rounded-full bg-white/5"></div>

    <i class="fa-solid fa-calendar-check absolute right-12 bottom-8 text-white/10 text-8xl hidden md:block"></i>
</div>


<!-- Statistics -->
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-lg font-extrabold text-[#193B68]">Ringkasan Data</h2>
        <p class="text-xs text-slate-400 mt-1">Informasi keseluruhan EventKita</p>
    </div>

    <span class="text-xs text-slate-400">
        <i class="fa-regular fa-clock mr-1"></i>
        {{ now()->format('d M Y') }}
    </span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <!-- Workshop -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-5">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-3 py-1 rounded-full">
                WORKSHOP
            </span>
        </div>

        <p class="text-xs text-slate-400 font-medium">Total Workshop</p>
        <h3 class="text-3xl font-extrabold text-[#193B68] mt-1">
            {{ $stats['workshops'] }}
        </h3>
        <a href="{{ route('workshops.index') }}" class="text-xs text-blue-700 font-semibold mt-4 inline-block">
            Lihat workshop <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <!-- Category -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-5">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <span class="text-[10px] font-bold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full">
                KATEGORI
            </span>
        </div>

        <p class="text-xs text-slate-400 font-medium">Total Kategori</p>
        <h3 class="text-3xl font-extrabold text-[#193B68] mt-1">
            {{ $stats['categories'] }}
        </h3>
        <a href="{{ route('categories.index') }}" class="text-xs text-indigo-700 font-semibold mt-4 inline-block">
            Lihat kategori <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <!-- Participants -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-5">
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
            <span class="text-[10px] font-bold text-sky-700 bg-sky-50 px-3 py-1 rounded-full">
                PESERTA
            </span>
        </div>

        <p class="text-xs text-slate-400 font-medium">Peserta Terdaftar</p>
        <h3 class="text-3xl font-extrabold text-[#193B68] mt-1">
            {{ $stats['participants'] }}
        </h3>
        <a href="{{ route('participants.index') }}" class="text-xs text-sky-700 font-semibold mt-4 inline-block">
            Lihat peserta <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <!-- Registration -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-5">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
                PENDAFTARAN
            </span>
        </div>

        <p class="text-xs text-slate-400 font-medium">Total Pendaftaran</p>
        <h3 class="text-3xl font-extrabold text-[#193B68] mt-1">
            {{ $stats['registrations'] }}
        </h3>
        <a href="{{ route('registrations.index') }}" class="text-xs text-emerald-700 font-semibold mt-4 inline-block">
            Lihat pendaftaran <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

</div>


<!-- Main Dashboard Content -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

    <!-- Recent Registrations -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

        <div class="p-5 md:p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-[#193B68]">Pendaftaran Terbaru</h2>
                <p class="text-xs text-slate-400 mt-1">Aktivitas pendaftaran workshop terbaru</p>
            </div>

            <a href="{{ route('registrations.index') }}"
               class="text-xs font-bold text-blue-700 hover:text-blue-900">
                Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Peserta</th>
                        <th class="px-5 py-4">Workshop</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($recentRegistrations as $reg)
                        <tr class="hover:bg-blue-50/40 transition">

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-[#193B68] flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($reg->participant->name ?? '?', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-bold text-slate-700">
                                            {{ $reg->participant->name ?? 'Peserta tidak tersedia' }}
                                        </p>
                                        <p class="text-[10px] text-slate-400">
                                            {{ ucfirst($reg->participant->type ?? '-') }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold text-slate-600">
                                    {{ $reg->workshops->count() }} Workshop
                                </span>
                            </td>

                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $reg->registration_date->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('registrations.show', $reg) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition"
                                   title="Lihat detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-14 text-center">
                                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-300 flex items-center justify-center mx-auto mb-3 text-2xl">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                </div>

                                <p class="text-sm font-bold text-slate-600">Belum ada pendaftaran</p>
                                <p class="text-xs text-slate-400 mt-1">
                                    Data pendaftaran akan muncul di sini.
                                </p>

                                <a href="{{ route('registrations.create') }}"
                                   class="inline-block mt-4 px-4 py-2 rounded-lg bg-[#193B68] text-white text-xs font-semibold">
                                    Buat Pendaftaran
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>


    <!-- Category Summary -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 md:p-6">

        <div class="mb-6">
            <h2 class="font-extrabold text-[#193B68]">Kategori Workshop</h2>
            <p class="text-xs text-slate-400 mt-1">Kategori berdasarkan jumlah workshop</p>
        </div>

        @forelse ($categories as $category)
            <div class="mb-5 last:mb-0">

                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-600">
                        {{ $category->name }}
                    </span>

                    <span class="text-xs font-bold text-[#193B68]">
                        {{ $category->workshops_count }}
                    </span>
                </div>

                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-[#193B68] to-[#4C83D1]"
                         style="width: {{ $categories->max('workshops_count') > 0 ? ($category->workshops_count / $categories->max('workshops_count')) * 100 : 0 }}%">
                    </div>
                </div>

            </div>
        @empty
            <div class="py-10 text-center">
                <i class="fa-solid fa-layer-group text-3xl text-blue-200 mb-3"></i>
                <p class="text-sm font-semibold text-slate-500">Belum ada kategori</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan kategori workshop terlebih dahulu.</p>

                <a href="{{ route('categories.create') }}"
                   class="inline-block mt-4 text-xs font-bold text-blue-700">
                    + Tambah Kategori
                </a>
            </div>
        @endforelse

        <a href="{{ route('categories.index') }}"
           class="mt-7 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-700">
            Kelola Kategori
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</div>


<!-- Quick Access -->
<div class="mb-4">
    <h2 class="text-lg font-extrabold text-[#193B68]">Akses Cepat</h2>
    <p class="text-xs text-slate-400 mt-1">Pilih menu untuk mengelola EventKita</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

    <a href="{{ route('categories.create') }}"
       class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition group">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center text-blue-700 text-lg mb-4 group-hover:bg-[#193B68] group-hover:text-white transition">
            <i class="fa-solid fa-folder-plus"></i>
        </div>
        <h3 class="font-bold text-sm text-[#193B68]">Tambah Kategori</h3>
        <p class="text-xs text-slate-400 mt-1">Buat kategori workshop baru.</p>
    </a>

    <a href="{{ route('workshops.create') }}"
       class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition group">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center text-blue-700 text-lg mb-4 group-hover:bg-[#193B68] group-hover:text-white transition">
            <i class="fa-solid fa-calendar-plus"></i>
        </div>
        <h3 class="font-bold text-sm text-[#193B68]">Tambah Workshop</h3>
        <p class="text-xs text-slate-400 mt-1">Buat kegiatan pelatihan baru.</p>
    </a>

    <a href="{{ route('participants.create') }}"
       class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition group">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center text-blue-700 text-lg mb-4 group-hover:bg-[#193B68] group-hover:text-white transition">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h3 class="font-bold text-sm text-[#193B68]">Tambah Peserta</h3>
        <p class="text-xs text-slate-400 mt-1">Daftarkan peserta baru.</p>
    </a>

    <a href="{{ route('registrations.create') }}"
       class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition group">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center text-blue-700 text-lg mb-4 group-hover:bg-[#193B68] group-hover:text-white transition">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <h3 class="font-bold text-sm text-[#193B68]">Buat Pendaftaran</h3>
        <p class="text-xs text-slate-400 mt-1">Daftarkan peserta ke workshop.</p>
    </a>

</div>

@endsection