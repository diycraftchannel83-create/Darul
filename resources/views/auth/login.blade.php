<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk SIAKAD - STIT Darul Ilmi Tasikmalaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f0fdf4] text-slate-900 antialiased">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-emerald-950 via-emerald-800 to-[#16a34a] p-12 text-white">
            <a href="{{ route('portal.index') }}" class="flex items-center gap-3 font-bold text-lg">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo STIT Darul Ilmi" class="h-12 w-12 rounded-xl bg-white object-contain p-1">
                <span>STIT Darul Ilmi Tasikmalaya</span>
            </a>
            <div class="max-w-lg">
                <p class="mb-3 text-sm font-semibold uppercase tracking-[.2em] text-emerald-200">Sistem Informasi Akademik</p>
                <h1 class="text-4xl font-bold leading-tight">Selamat Datang di Portal SIAKAD</h1>
                <p class="mt-5 leading-7 text-emerald-50">Akses layanan akademik mahasiswa, dosen, dan pengelola kampus melalui satu sistem terintegrasi.</p>
            </div>
            <p class="text-sm text-emerald-100">© {{ date('Y') }} STIT Darul Ilmi Tasikmalaya</p>
        </section>

        <section class="flex items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center lg:hidden">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo STIT Darul Ilmi" class="mx-auto mb-3 h-16 w-16 rounded-xl border border-emerald-200 bg-white object-contain p-1">
                    <h1 class="text-xl font-bold">STIT Darul Ilmi Tasikmalaya</h1>
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-7 shadow-xl shadow-emerald-900/5 sm:p-9">
                    <a href="{{ route('portal.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">← Kembali ke halaman utama</a>
                    <h2 class="mt-6 text-2xl font-bold">Masuk ke SIAKAD</h2>
                    <p class="mt-2 text-sm text-slate-500">Gunakan username, NIM, NIDN, atau email akun Anda.</p>

                    @if ($errors->any())
                        <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-5">
                        @csrf
                        <div>
                            <label for="login" class="mb-2 block text-sm font-semibold text-slate-700">Username / NIM / NIDN / Email</label>
                            <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus autocomplete="username"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100"
                                placeholder="Masukkan identitas akun">
                        </div>
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100"
                                placeholder="Masukkan password">
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-[#16a34a] px-4 py-3 font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            Masuk
                        </button>
                    </form>
                </div>
                <p class="mt-6 text-center text-xs text-slate-500">Pastikan Anda menggunakan akun SIAKAD yang terdaftar.</p>
            </div>
        </section>
    </main>
</body>
</html>
