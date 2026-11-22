<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Toko Kelontong Mandiri')</title>

    <!-- Custom SVG Favicon (Geometric Retail Awning & Basket Emblem) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Cpath d='M4 14L18 4L32 14H4Z' fill='%23D71920'/%3E%3Cpath d='M7 14L18 6.5L29 14H7Z' fill='%23FFCC00'/%3E%3Crect x='7' y='16' width='22' height='15' rx='2' fill='%230052A5'/%3E%3Cpath d='M14 16V20C14 22.2 15.8 24 18 24C20.2 24 22 22.2 22 20V16' stroke='%23FFFFFF' stroke-width='2.5' stroke-linecap='round' fill='none'/%3E%3Ccircle cx='18' cy='27' r='1.5' fill='%23FFCC00'/%3E%3C/svg%3E">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        alfa: {
                            blue: '#0052A5',
                            red: '#D71920',
                            redDark: '#B9151B',
                            yellow: '#FFCC00',
                            yellowDark: '#EAB308',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Animation utilities with ease-out-expo cubic-bezier(0.22, 1, 0.36, 1) */
        @keyframes posFadeUp {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes badgePop {
            0% { transform: scale(0.85); }
            50% { transform: scale(1.12); }
            100% { transform: scale(1); }
        }

        @keyframes checkmarkPop {
            0% { transform: scale(0) rotate(-15deg); opacity: 0; }
            60% { transform: scale(1.15) rotate(5deg); }
            100% { transform: scale(1) rotate(0); opacity: 1; }
        }

        @keyframes priceMicroBump {
            0% { transform: scale(1); }
            50% { transform: scale(1.04); }
            100% { transform: scale(1); }
        }

        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }

        .animate-pos-fade-up {
            animation: posFadeUp 180ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-badge-pop {
            animation: badgePop 180ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-checkmark-pop {
            animation: checkmarkPop 250ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-price-bump {
            animation: priceMicroBump 180ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-toast-progress {
            animation: toastProgress 8s linear forwards;
        }

        /* Respect User Motion Preferences */
        @media (prefers-reduced-motion: reduce) {
            *, ::before, ::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* Thermal Receipt 80mm Print Styles */
        @media print {
            * {
                animation: none !important;
                transition: none !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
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
                width: 80mm;
                max-width: 80mm;
                margin: 0;
                padding: 4mm;
                background: white;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#F3F5F8] text-slate-900 antialiased h-screen overflow-hidden flex flex-col font-sans select-none"
      x-data="{
          topBarClock: '',
          initClock() {
              this.updateClock();
              setInterval(() => this.updateClock(), 1000);
          },
          updateClock() {
              const now = new Date();
              this.topBarClock = now.toLocaleDateString('id-ID', {
                  timeZone: 'Asia/Jakarta',
                  day: 'numeric',
                  month: 'short',
                  year: 'numeric'
              }) + ' ' + now.toLocaleTimeString('id-ID', {
                  timeZone: 'Asia/Jakarta',
                  hour: '2-digit',
                  minute: '2-digit',
                  second: '2-digit'
              }) + ' WIB';
          }
      }"
      x-init="initClock()">

    <!-- TOP HEADER BAR RETAIL ALFAMART (h-14, solid #0052A5) -->
    <header class="h-14 bg-[#0052A5] text-white pr-6 flex items-center justify-between shrink-0 z-30 no-print shadow-sm overflow-hidden">
        <!-- Kiri: White Brand Signboard dengan clip-path miring tajam -->
        <a href="{{ route('pos.index') }}"
           class="group bg-white h-full pl-5 pr-8 flex items-center gap-2.5 shrink-0 transition-opacity hover:opacity-95"
           style="clip-path: polygon(0 0, 100% 0, 91% 100%, 0 100%);"
           title="Toko Kelontong Mandiri">
            <!-- Custom Inline SVG Emblem (w-8 h-8) -->
            <svg class="w-8 h-8 shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Roof / Canopy in Red #D71920 -->
                <path d="M4 14L18 4L32 14H4Z" fill="#D71920"/>
                <!-- Yellow ribbon accent stripe on awning #FFCC00 -->
                <path d="M7 14L18 6.5L29 14H7Z" fill="#FFCC00"/>
                <!-- Basket / Store front in Blue #0052A5 -->
                <rect x="7" y="16" width="22" height="15" rx="2" fill="#0052A5"/>
                <!-- Basket handle in White -->
                <path d="M14 16V20C14 22.2091 15.7909 24 18 24C20.2091 24 22 22.2091 22 20V16" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
                <!-- Accent dot in Yellow -->
                <circle cx="18" cy="27" r="1.5" fill="#FFCC00"/>
            </svg>

            <!-- Two-Tone Retail Wordmark & Arched Ribbon -->
            <div class="flex flex-col">
                <div class="flex items-center text-lg leading-none font-sans">
                    <span class="font-extrabold tracking-tight text-[#0052A5]">Kelontong</span><span class="font-extrabold italic tracking-tight text-[#D71920]">Mandiri</span>
                </div>
                <!-- Inline SVG pita lengkung ganda tipis (~5px tinggi) -->
                <svg class="w-full h-[5px] mt-0.5" viewBox="0 0 110 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 2C35 4.5 75 4.5 109 2" stroke="#D71920" stroke-width="2" stroke-linecap="round"/>
                    <path d="M6 4.5C36 6.5 74 6.5 104 4.5" stroke="#FFCC00" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
        </a>

        <!-- Tengah: 3 Menu Navigasi Horizontal Lega dengan Gap 8 -->
        <nav class="flex items-center gap-8 h-full">
            <!-- Menu 1: Kasir -->
            <a href="{{ route('pos.index') }}"
               class="group relative inline-flex items-center h-full px-2 whitespace-nowrap text-sm border-b-[3px] transition-colors {{ request()->routeIs('pos.*') ? 'border-[#FFCC00] text-white font-semibold' : 'border-transparent text-blue-100 hover:text-white hover:border-[#FFCC00]/50' }}">
                <span>Kasir</span>
            </a>

            <!-- Menu 2: Daftar Barang -->
            <a href="{{ route('products.index') }}"
               class="group relative inline-flex items-center h-full px-2 whitespace-nowrap text-sm border-b-[3px] transition-colors {{ request()->routeIs('products.*') ? 'border-[#FFCC00] text-white font-semibold' : 'border-transparent text-blue-100 hover:text-white hover:border-[#FFCC00]/50' }}">
                <span>Daftar Barang</span>
            </a>

            <!-- Menu 3: Riwayat & Laporan -->
            <a href="{{ route('transactions.index') }}"
               class="group relative inline-flex items-center h-full px-2 whitespace-nowrap text-sm border-b-[3px] transition-colors {{ request()->routeIs('transactions.*') ? 'border-[#FFCC00] text-white font-semibold' : 'border-transparent text-blue-100 hover:text-white hover:border-[#FFCC00]/50' }}">
                <span>Riwayat & Laporan</span>
            </a>
        </nav>

        <!-- Kanan: Tanggal & Jam WIB Polos Bersih (Tanpa Titik / Kotak) -->
        <div class="text-xs font-mono text-blue-100 tabular-nums font-medium tracking-tight"
             x-text="topBarClock">
        </div>
    </header>

    <!-- SIGNATURE ALFAMART TWIN RIBBON (Merah #D71920 3px + Kuning #FFCC00 2px) -->
    <div class="w-full shrink-0 no-print">
        <div class="h-[3px] bg-[#D71920] w-full"></div>
        <div class="h-[2px] bg-[#FFCC00] w-full"></div>
    </div>

    <!-- BANNER ALERT STOK MENIPIS GLOBAL (Muncul jika ada barang < 5 pcs) -->
    @if(!empty($lowStockCount) && $lowStockCount > 0)
        <div class="bg-[#FFFBEB] border-b border-[#FDE68A] px-6 py-2 border-l-4 border-l-[#D71920] flex items-center justify-between no-print shrink-0 shadow-2xs">
            <div class="flex items-center gap-2.5">
                <span class="bg-[#D71920] text-white text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-sm shrink-0">
                    STOK MENIPIS
                </span>
                <span class="text-xs font-medium text-slate-800">
                    {{ $lowStockCount }} barang di bawah batas aman (&lt; 5 unit)@if(!empty($lowStockProducts)): <strong>{{ implode(', ', $lowStockProducts) }}</strong>{{ $lowStockCount > count($lowStockProducts) ? ', dll.' : '' }}@endif
                </span>
            </div>
            @if(!request()->routeIs('products.*'))
                <a href="{{ route('products.index', ['status' => 'low_stock']) }}"
                   class="font-bold text-[#D71920] hover:text-[#B9151B] text-xs hover:underline shrink-0">
                    Kelola Stok &rarr;
                </a>
            @endif
        </div>
    @endif

    <!-- FLASH NOTIFICATIONS (Pesan Sukses / Error) -->
    @if(session('success'))
        <div class="mx-6 mt-3 px-4 py-2.5 rounded-md bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-semibold flex items-center justify-between shrink-0 no-print shadow-xs animate-pos-fade-up">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mx-6 mt-3 px-4 py-2.5 rounded-md bg-rose-50 border border-rose-300 text-rose-800 text-xs font-semibold flex items-center justify-between shrink-0 no-print shadow-xs animate-pos-fade-up">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- MAIN WORKSPACE: Mengambil seluruh sisa tinggi layar dengan animasi masuk super cepat (180ms) -->
    <main class="flex-1 min-h-0 animate-pos-fade-up @yield('main_class', 'overflow-y-auto')">
        @yield('content')
    </main>

    <!-- STATUS BAR TERANG TENANG (Menyatu Rapi dengan Desain POS) -->
    <footer class="bg-white border-t border-slate-200 px-6 py-2 text-xs text-slate-500 flex items-center justify-between shrink-0 no-print">
        <div>
            <span>Sumber: </span>
            <span class="font-medium {{ ($telemetrySource ?? 'Database') === 'Redis' ? 'text-emerald-700' : 'text-slate-700' }}">
                {{ ($telemetrySource ?? 'Database') === 'Redis' ? 'Redis cache' : 'Database' }}
            </span>
        </div>
        <div>
            <span>Waktu respons: <span class="font-medium text-slate-700 tabular-nums">{{ $telemetryResponseTime ?? 0 }} ms</span></span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
