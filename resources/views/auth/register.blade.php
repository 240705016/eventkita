<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — EventKita</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F5F7FB] flex items-center justify-center p-4">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden grid grid-cols-1 md:grid-cols-2">

        {{-- Panel Kiri --}}
        <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-[#142B49] via-[#193B68] to-[#3568B8] p-10 text-white relative overflow-hidden">

            <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-white/5"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-white/5"></div>

            <div class="relative">

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold tracking-wide">
                            EventKita
                        </h1>
                        <p class="text-xs text-blue-200">
                            Campus Event Management
                        </p>
                    </div>
                </div>

                <div class="mt-24">
                    <p class="text-xs font-bold tracking-[3px] text-blue-200 uppercase">
                        Join EventKita
                    </p>

                    <h2 class="text-4xl font-extrabold leading-tight mt-4">
                        Mulai Kelola Kegiatan Kampus Bersama Kami.
                    </h2>

                    <p class="text-sm text-blue-100 leading-relaxed mt-5 max-w-sm">
                        Buat akun panitia dan nikmati kemudahan
                        mengelola workshop serta pendaftaran peserta
                        dalam satu platform.
                    </p>
                </div>

                <div class="mt-10 space-y-4">

                    <div class="flex items-center gap-3 text-sm text-blue-50">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        Registrasi akun dengan mudah
                    </div>

                    <div class="flex items-center gap-3 text-sm text-blue-50">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        Kelola berbagai kegiatan kampus
                    </div>

                    <div class="flex items-center gap-3 text-sm text-blue-50">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        Pantau data secara terorganisir
                    </div>

                </div>
            </div>

            <p class="relative text-xs text-blue-200 mt-12">
                © {{ date('Y') }} EventKita. All rights reserved.
            </p>

        </div>

        {{-- Panel Kanan --}}
        <div class="p-7 sm:p-10 lg:p-12 flex flex-col justify-center">

            <div class="mb-7">

                <div class="md:hidden flex items-center gap-3 mb-8">
                    <div class="w-11 h-11 rounded-xl bg-[#193B68] text-white flex items-center justify-center">
                        <i class="fas fa-calendar-check text-xl"></i>
                    </div>

                    <div>
                        <h1 class="text-lg font-extrabold text-[#193B68]">
                            EventKita
                        </h1>
                        <p class="text-xs text-slate-400">
                            Campus Event Management
                        </p>
                    </div>
                </div>

                <p class="text-sm font-semibold text-blue-600">
                    BUAT AKUN BARU
                </p>

                <h2 class="text-3xl font-extrabold text-slate-800 mt-2">
                    Daftar Akun
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Lengkapi informasi berikut untuk membuat akun panitia.
                </p>

            </div>

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="fas fa-circle-exclamation mt-0.5"></i>
                    <div class="text-xs font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form Register --}}
            <form method="POST" action="{{ url('/register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Lengkap
                    </label>

                    <div class="relative">
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            class="w-full rounded-xl border border-slate-300 pl-11 pr-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Alamat Email
                    </label>

                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            class="w-full rounded-xl border border-slate-300 pl-11 pr-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Password
                    </label>

                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input type="password"
                            name="password"
                            placeholder="Buat password"
                            required
                            class="w-full rounded-xl border border-slate-300 pl-11 pr-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Konfirmasi Password
                    </label>

                    <div class="relative">
                        <i class="fas fa-shield-halved absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            class="w-full rounded-xl border border-slate-300 pl-11 pr-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#193B68] hover:bg-[#142B49] text-white text-sm font-bold shadow-lg shadow-blue-900/10 transition flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    Buat Akun EventKita
                </button>

            </form>

            <div class="flex items-center gap-4 my-6">
                <div class="flex-1 h-px bg-slate-200"></div>
                <span class="text-xs text-slate-400">ATAU</span>
                <div class="flex-1 h-px bg-slate-200"></div>
            </div>

            <p class="text-sm text-slate-500 text-center">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="text-[#193B68] font-bold hover:text-blue-600 transition">
                    Masuk sekarang
                </a>
            </p>

            <p class="text-xs text-slate-400 text-center mt-8">
                EventKita — Sistem Manajemen Workshop Kampus
            </p>

        </div>

    </div>

</body>
</html>