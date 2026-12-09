<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD STIT Darul Ilmi Tasikmalaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f0fdf4] text-slate-900 antialiased">
    <header class="bg-white border-b border-emerald-200">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-8">
            <a href="{{ route('portal.index') }}" class="flex items-center gap-3 font-bold text-slate-900">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo STIT Darul Ilmi" class="w-9 h-9 rounded-lg border border-emerald-200 object-contain">
                <span>STIT Darul Ilmi Tasikmalaya</span>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="#artikel" class="hover:text-[#16a34a]">Berita Kampus</a>
                <a href="#statistik" class="hover:text-[#16a34a]">Statistik</a>
            </nav>
            <a href="{{ route('login') }}" class="px-4 py-2 bg-[#16a34a] text-white text-sm font-semibold rounded-lg">Masuk SIAKAD</a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8 space-y-8">
        <section id="artikel" class="space-y-4">
            <h2 class="text-2xl font-bold">Artikel & Berita Kampus</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($articles as $art)
                    <article class="bg-white border border-emerald-200 rounded-xl p-5 space-y-2">
                        <span class="text-xs text-[#16a34a] font-medium">{{ $art->kategori }} · {{ $art->tanggal_publikasi }}</span>
                        <h3 class="font-bold text-slate-900">{{ $art->judul }}</h3>
                        <p class="text-sm text-slate-600">{{ $art->ringkasan }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="h-[200px] rounded-2xl bg-gradient-to-r from-emerald-900 to-[#16a34a] text-white px-8 flex flex-col justify-center">
            <h1 class="text-2xl font-bold">{{ $settings->hero_judul ?? 'Kampus STIT Darul Ilmi Tasikmalaya' }}</h1>
            <p class="text-sm text-emerald-50 mt-1">{{ $settings->hero_subjudul ?? '' }}</p>
        </section>
    </main>
</body>
</html>
