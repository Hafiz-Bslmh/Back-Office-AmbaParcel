<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'A&P Logistik - Back Office')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-50 text-slate-800">
    <x-navbar />

    <aside class="w-64 bg-white border-r border-slate-200 fixed top-16 bottom-0 left-0 z-30 hidden lg:flex flex-col">
        <div class="px-4 pt-6 text-[10px] font-bold uppercase tracking-widest text-slate-400">Navigasi Utama</div>
        <nav class="p-3 space-y-1 text-sm">
            @php($menus = [['dashboard', 'Dashboard', 'layout-dashboard'], ['shipments', 'Data Paket & Resi', 'package'], ['couriers', 'Manajemen Kurir', 'truck'], ['hubs', 'Hub & Drop Point', 'map-pin'], ['cod', 'Keuangan & COD', 'wallet'], ['reports', 'Laporan & Analitik', 'chart-no-axes-column']])
            @foreach ($menus as [$key, $label, $icon])
                @php($href = \Illuminate\Support\Facades\Route::has('admin.' . $key) ? route('admin.' . $key) : '#')
                <a href="{{ $href }}"
                    class="nav-link flex items-center gap-3 px-3 py-3 rounded-xl font-semibold {{ request()->routeIs('admin.' . $key . '*') ? 'nav-active' : 'text-slate-600' }}"><i
                        data-lucide="{{ $icon }}" class="w-4 h-4"></i>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="mt-auto p-4 border-t border-slate-100"><a href="{{ route('logout') }}"
                class="flex items-center gap-3 px-3 py-2 text-sm font-semibold text-red-600 rounded-xl hover:bg-red-50"><i
                    data-lucide="log-out" class="w-4 h-4"></i>Keluar</a></div>
    </aside>

    <div class="lg:ml-64 pt-16 min-h-screen">
        <main class="p-4 sm:p-6 lg:p-8 max-w-[1600px] mx-auto">
            <div class="mb-4 text-sm text-slate-500">Back Office / <span
                    class="font-semibold text-slate-800">@yield('section', 'Dashboard')</span></div>
            @if (session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700"><b>Periksa kembali
                        input:</b>
                    <ul class="list-disc ml-5 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <script>
        if (window.lucide) lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>
