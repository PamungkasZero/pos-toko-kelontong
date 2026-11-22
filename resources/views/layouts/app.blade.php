<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Kelontong Mandiri')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#FFF7ED',
                            500: '#F97316',
                            600: '#EA580C',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js (CDN, defer) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9FA;
            color: #111827;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        [x-cloak] {
            display: none !important;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-receipt, #printable-receipt * {
                visibility: visible;
            }
            #printable-receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 12px;
                background: white;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#F8F9FA] text-gray-900 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Left Icon Rail (Desktop w-20, Mobile Bar Atas) -->
    <aside class="w-full md:w-20 bg-white border-b md:border-b-0 md:border-r border-gray-100 flex md:flex-col items-center justify-between md:justify-start py-3 md:py-5 px-4 md:px-0 shrink-0 z-30 no-print">
        <!-- Logo Monogram 'K' -->
        <a href="{{ route('pos.index') }}" class="w-11 h-11 rounded-2xl bg-orange-500 text-white font-bold flex items-center justify-center text-xl shadow-sm hover:bg-orange-600 transition md:mb-8" title="Toko Kelontong Mandiri">
            K
        </a>

        <!-- 3 Menu Navigasi Vertikal -->
        <nav class="flex md:flex-col items-center gap-2 md:gap-3 w-full md:w-auto justify-end md:justify-start">
            <!-- Kasir -->
            <a href="{{ route('pos.index') }}"
               class="w-16 h-16 rounded-2xl flex flex-col items-center justify-center text-xs font-medium transition {{ request()->routeIs('pos.*') ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}"
               title="Kasir">
                <svg class="w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span>Kasir</span>
            </a>

            <!-- Barang -->
            <a href="{{ route('products.index') }}"
               class="w-16 h-16 rounded-2xl flex flex-col items-center justify-center text-xs font-medium transition {{ request()->routeIs('products.*') ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}"
               title="Barang">
                <svg class="w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>Barang</span>
            </a>

            <!-- Riwayat -->
            <a href="{{ route('transactions.index') }}"
               class="w-16 h-16 rounded-2xl flex flex-col items-center justify-center text-xs font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}"
               title="Riwayat">
                <svg class="w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span>Riwayat</span>
            </a>
        </nav>
    </aside>

    <!-- Main Workspace Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">

        <!-- Banner Alert Stok Menipis (Global) -->
        @if(!empty($lowStockCount) && $lowStockCount > 0)
            <div class="bg-red-50 border-b border-red-100 px-6 py-2.5 flex items-center justify-between text-xs text-red-700 no-print">
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                    <span>
                        Terdapat <strong>{{ $lowStockCount }}</strong> barang dengan stok menipis (&lt; 5)@if(!empty($lowStockProducts)) ({{ implode(', ', $lowStockProducts) }}{{ $lowStockCount > count($lowStockProducts) ? ', dll.' : '' }})@endif!
                    </span>
                </div>
                <a href="{{ route('products.index') }}" class="font-medium text-red-700 underline hover:text-red-900 shrink-0">Lihat Daftar Barang &rarr;</a>
            </div>
        @endif

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mx-6 mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800 text-sm flex items-center justify-between no-print">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 p-4 rounded-xl bg-red-50 border border-red-100 text-red-800 text-sm flex items-center justify-between no-print">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        <main class="flex-1 @yield('main_class', 'p-6 md:p-8')">
            @yield('content')
        </main>

        <!-- Footer Status Sistem (Global) -->
        <footer class="mt-auto border-t border-gray-100 bg-white/70 px-6 py-2.5 text-xs text-gray-400 flex items-center justify-between no-print">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full {{ ($telemetrySource ?? 'Database') === 'Redis cache' ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                <span>Sumber: {{ $telemetrySource ?? 'Database' }}</span>
            </div>
            <div class="tabular-nums">
                Waktu respons: {{ $telemetryResponseTime ?? '0' }} ms
            </div>
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
