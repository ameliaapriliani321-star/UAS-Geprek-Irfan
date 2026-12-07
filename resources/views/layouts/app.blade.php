<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#C62828">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <title>@yield('title', 'Beranda') - Geprek Irfan Sambalado</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'] },
                    colors: {
                        brand: {
                            50: '#FDECEC', 100: '#FAD4D4', 200: '#F4A9A9',
                            300: '#EC7B7B', 400: '#E05252', 500: '#D23A3A',
                            600: '#C62828', 700: '#A71F1F', 800: '#861818',
                            900: '#651212'
                        },
                        accent: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                        cream: { 50: '#FFFDFA', 100: '#FFF8F1', 200: '#F1E4D6' },
                        ink: { 600: '#7A6657', 900: '#3B2314' },
                        success: {
                            DEFAULT: '#2E7D32', 50: '#E8F5E9', 100: '#E8F5E9',
                            200: '#C8E6C9', 300: '#A5D6A7', 400: '#81C784',
                            500: '#4CAF50', 600: '#388E3C', 700: '#2E7D32',
                            800: '#1B5E20', 900: '#0F3D14'
                        },
                        danger: {
                            DEFAULT: '#B71C1C', 50: '#FDECEC', 100: '#FDECEC',
                            200: '#F7B6B6', 300: '#EC8E8E', 400: '#D95656',
                            500: '#C62828', 600: '#B71C1C', 700: '#9D1717',
                            800: '#801313', 900: '#651010'
                        },
                        warning: {
                            DEFAULT: '#F59E0B', 50: '#FFF4DB', 100: '#FFF4DB',
                            200: '#FDE1A8', 300: '#FCD77A', 400: '#FBBF24',
                            500: '#F59E0B', 600: '#D97706', 700: '#925600',
                            800: '#6D3F00', 900: '#4C2B00'
                        }
                    }
                }
            }
        };
    </script>
    <style>
        body { background: #FFF8F1; color: #3B2314; }
        .app-card { border: 1px solid #F1E4D6; border-radius: 1rem; background: #fff; box-shadow: 0 8px 24px rgba(59, 35, 20, .045); }
        .app-input { min-height: 44px; width: 100%; border: 1px solid #F1E4D6; border-radius: .75rem; background: #fff; padding: .625rem .875rem; color: #3B2314; transition: border-color .2s, box-shadow .2s; }
        .app-input:focus { outline: none; border-color: #D23A3A; box-shadow: 0 0 0 3px rgba(236, 123, 123, .35); }
        .app-button { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: .5rem; border-radius: .75rem; padding: .625rem 1rem; font-weight: 700; transition: background-color .2s, transform .2s, box-shadow .2s; }
        .app-button:focus-visible, a:focus-visible, button:focus-visible { outline: 3px solid rgba(236, 123, 123, .8); outline-offset: 2px; }
        .app-button-primary { background: #C62828; color: #fff; box-shadow: 0 4px 10px rgba(198, 40, 40, .16); }
        .app-button-primary:hover { background: #A71F1F; transform: translateY(-1px); }
        .app-button-secondary { border: 1px solid #F1E4D6; background: #fff; color: #3B2314; }
        .app-button-secondary:hover { background: #FFF8F1; }
        .app-table thead { background: #FFF8F1; color: #7A6657; }
        .app-table thead th { position: sticky; top: 0; z-index: 1; white-space: nowrap; font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
        .app-table tbody tr { border-top: 1px solid #F1E4D6; }
        .app-table tbody tr:nth-child(even) { background: #FFFDFA; }
        .app-table tbody tr:hover { background: #FFF8F1; }
        .app-page { animation: page-in .3s ease-out both; }
        @keyframes page-in { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
    @yield('head')
</head>
<body class="min-h-screen font-sans text-ink-900 antialiased">
@auth
    @php
        $role = auth()->user()->role;
        $navigation = $role === 'kasir'
            ? [
                ['label' => 'Pesanan', 'route' => 'orders.index', 'active' => 'orders.index|orders.show'],
                ['label' => 'Catat Pesanan', 'route' => 'orders.create', 'active' => 'orders.create'],
                ['label' => 'Stok Harian', 'route' => 'stock.index', 'active' => 'stock.index|stock.create'],
                ['label' => 'Kas', 'route' => 'cash.index', 'active' => 'cash.index|cash.create'],
            ]
            : ($role === 'dapur'
                ? [['label' => 'Pesanan Dapur', 'route' => 'kitchen.index', 'active' => 'kitchen.index']]
                : ($role === 'pemilik'
                    ? [
                        ['label' => 'Rekap Outlet', 'route' => 'reports.rekap', 'active' => 'reports.rekap'],
                        ['label' => 'Telusuri Selisih', 'route' => 'reports.selisih', 'active' => 'reports.selisih'],
                        ['label' => 'Kelola Menu', 'route' => 'menus.index', 'active' => 'menus.index'],
                    ]
                    : []));
    @endphp
    <nav class="sticky top-0 z-30 border-b border-brand-800/10 bg-brand-600 text-white shadow-lg shadow-brand-900/10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex min-h-[72px] items-center justify-between gap-4">
                <a href="{{ count($navigation) ? route($navigation[0]['route']) : '#' }}" class="flex min-w-0 items-center gap-3" aria-label="Geprek Irfan Sambalado">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/15" aria-hidden="true">
                        <img src="{{ asset('favicon.ico') }}?v=2" alt="" class="h-8 w-8 object-contain">
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-extrabold tracking-tight sm:text-base">Geprek Irfan</span>
                        <span class="block text-xs text-white/85">Sambalado</span>
                    </span>
                </a>
                <div class="hidden items-center gap-1 lg:flex">
                    @foreach ($navigation as $item)
                        @php $activeRoutes = explode('|', $item['active']); @endphp
                        <a href="{{ route($item['route']) }}" class="rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs(...$activeRoutes) ? 'bg-accent-400 text-ink-900' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
                <div class="hidden items-center gap-3 lg:flex">
                    <div class="text-right leading-tight">
                        <div class="text-sm font-bold">{{ auth()->user()->name }}</div>
                        <div class="mt-1 flex items-center justify-end gap-1.5 text-xs text-white/85">
                            <span class="rounded-full bg-white/15 px-2 py-0.5">{{ auth()->user()->role_label }}</span>
                            @if (auth()->user()->outlet)<span class="max-w-32 truncate">{{ auth()->user()->outlet->nama }}</span>@endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="app-button border border-white/25 bg-white/10 px-3 text-sm text-white hover:bg-white/20" type="submit">Keluar</button>
                    </form>
                </div>
                <button id="nav-toggle" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 bg-white/10 lg:hidden" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-navigation">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
            <div id="mobile-navigation" class="hidden border-t border-white/15 pb-4 pt-3 lg:hidden">
                <div class="grid gap-1">
                    @foreach ($navigation as $item)
                        @php $activeRoutes = explode('|', $item['active']); @endphp
                        <a href="{{ route($item['route']) }}" class="rounded-xl px-3 py-3 text-sm font-semibold {{ request()->routeIs(...$activeRoutes) ? 'bg-accent-400 text-ink-900' : 'text-white/85 hover:bg-white/10' }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-white/15 pt-3">
                    <div class="text-sm">
                        <div class="font-bold">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-white/85">{{ auth()->user()->role_label }}@if(auth()->user()->outlet) · {{ auth()->user()->outlet->nama }}@endif</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="app-button border border-white/25 bg-white/10 px-3 text-sm text-white hover:bg-white/20" type="submit">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endauth

<main class="mx-auto min-h-[calc(100vh-150px)] max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
    @php
        $flashStyles = [
            'success' => ['bg' => 'bg-success-50', 'border' => 'border-success-200', 'text' => 'text-success-800', 'icon' => '✓'],
            'error' => ['bg' => 'bg-danger-50', 'border' => 'border-danger-200', 'text' => 'text-danger-800', 'icon' => '!'],
            'info' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'text' => 'text-blue-900', 'icon' => 'i'],
        ];
    @endphp
    @foreach ($flashStyles as $key => $style)
        @if (session($key))
            <div class="mb-5 flex items-start gap-3 rounded-2xl border {{ $style['border'] }} {{ $style['bg'] }} px-4 py-3.5 {{ $style['text'] }}" role="alert">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/80 text-sm font-extrabold">{{ $style['icon'] }}</span>
                <p class="flex-1 pt-0.5 text-sm font-medium">{{ session($key) }}</p>
                <button type="button" class="alert-close rounded-lg p-1 opacity-70 hover:bg-black/5 hover:opacity-100" aria-label="Tutup pesan"><svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
            </div>
        @endif
    @endforeach
    @if ($errors->any())
        <div class="mb-5 rounded-2xl border border-danger-200 bg-danger-50 px-4 py-4 text-danger-800" role="alert">
            <p class="font-bold">Data belum lengkap / tidak valid:</p>
            <ul class="mt-1 list-inside list-disc text-sm">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif
    <div class="app-page">
        @yield('content')
    </div>
</main>
<footer class="border-t border-cream-200/80 bg-white/70">
    <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 text-xs text-ink-600 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <span class="font-semibold text-ink-600">Geprek Irfan Sambalado</span>
        <span>Sistem pencatatan outlet · {{ now()->format('Y') }}</span>
    </div>
</footer>
<script>
    const navToggle = document.getElementById('nav-toggle');
    const mobileNavigation = document.getElementById('mobile-navigation');
    if (navToggle && mobileNavigation) {
        navToggle.addEventListener('click', () => {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!isExpanded));
            mobileNavigation.classList.toggle('hidden', isExpanded);
        });
    }
    document.querySelectorAll('.alert-close').forEach((button) => {
        button.addEventListener('click', () => button.closest('[role="alert"]').remove());
    });
</script>
@yield('scripts')
</body>
</html>
