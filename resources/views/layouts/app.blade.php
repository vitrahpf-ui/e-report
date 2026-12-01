<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#2563eb" />
    <title>Dashboard Warga · Suara Warga, Langkah Perubahan</title>
    <link rel="icon" href="{{ asset('assets/favicon.svg') }}" type="image/svg+xml" />

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'DM Sans', sans-serif;
                --font-display: 'Plus Jakarta Sans', sans-serif;
            }

            @layer base {
                button, a, input, textarea, select {
                    @apply focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600;
                }

                button:not(:disabled), select {
                    @apply cursor-pointer;
                }

                button:disabled {
                    @apply cursor-wait opacity-60;
                }
            }
        </style>
        <style>[x-cloak] { display: none !important; }</style>
</head>

<body class="bg-slate-50 font-sans text-slate-900 antialiased">
    <!-- TEMPLATE HTML STATIS — data contoh, tanpa backend atau JavaScript. -->
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:p-3">
        Langsung ke konten
    </a>

    <aside
        class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:translate-x-0 template-sidebar">
        <div class="flex h-23 shrink-0 items-center justify-between px-7">
            <a href="landing-page.html"
                class="inline-flex items-center gap-2.5 font-display text-xl font-extrabold tracking-tight text-slate-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"></path>
                        <path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"></path>
                    </svg>
                </span>
                <span>
                    E-Report
                    <span class="text-blue-600">.</span>
                </span>
            </a>
        </div>
        <div class="px-4 pt-5">
            <p class="mb-4 px-4 text-[10px] font-bold tracking-[.18em] text-slate-400">MENU
                {{ auth()->user()->role === 'admin' ? 'ADMINISTRATOR' : 'WARGA' }}</p>
            @if(auth()->user()->role === 'warga')
            <nav aria-label="Navigasi utama" class="space-y-1.5">
                <a href="{{ route('warga.dashboard') }}" aria-current="page"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('warga.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('laporan.index') }}" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('laporan.index') ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M20 7h-3a2 2 0 0 1-2-2V2"></path>
                        <path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"></path>
                        <path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"></path>
                    </svg>
                    Pengaduan Saya
                </a>
                <a href="{{ route('laporan.create') }}" aria-current="false"
                     class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('laporan.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M8 12h8"></path>
                        <path d="M12 8v8"></path>
                    </svg>
                    Buat Pengaduan
                </a>
                <a href="{{ route('profile') }}" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('profile') ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="8" r="5"></circle>
                        <path d="M20 21a8 8 0 0 0-16 0"></path>
                    </svg>
                    Profil Saya
                </a>
            </nav>
            @else
            <nav aria-label="Navigasi utama" class="space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" aria-current="page"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.laporan.index') }}" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.laporan.index') ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M20 7h-3a2 2 0 0 1-2-2V2"></path>
                        <path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"></path>
                        <path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"></path>
                    </svg>
                    Semua Pengaduan
                </a>
            </nav>
            @endif
        </div>
        <div class="mx-5 mt-auto mb-5 rounded-2xl bg-slate-50 p-4">
            <span class="mb-3 flex h-9 w-9 items-center justify-center rounded-xl bg-white text-blue-600 shadow-xs">
                <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path
                        d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z">
                    </path>
                    <path
                        d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66">
                    </path>
                    <path d="m18 15-2-2"></path>
                    <path d="m15 18-2-2"></path>
                </svg>
            </span>
            <p class="text-sm font-bold">Setiap suara berarti.</p>
            <p class="mt-2 text-xs leading-5 text-slate-500">
                Bersama wujudkan lingkungan yang nyaman untuk semua.
            </p>
        </div>
        <!-- FORM STATIS — tambahkan form dan aksi saat praktik. -->
        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 p-4">
            @csrf
            <button
                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-500 hover:bg-red-50 hover:text-red-600"
                type="submit">
                <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" x2="9" y1="12" y2="12"></line>
                </svg>
                Keluar
            </button>
        </form>
    </aside>
    <div class="lg:pl-64">
        <header class="flex h-23 items-center justify-between gap-4 border-b border-slate-200/80 bg-white px-5 sm:px-9">
            <div class="flex items-center gap-4">
                <div>
                    <p class="text-sm font-semibold">Dashboard  {{ auth()->user()->role === 'admin' ? 'admin' : 'warga' }}</p>
                    <p class="mt-1 hidden text-xs text-slate-400 sm:block">
                        Layanan pengaduan masyarakat
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-500 md:inline-flex">
                    26 Oktober 2026
                </span>
                <span class="mx-2 hidden h-8 w-px bg-slate-100 md:block"></span>
                @if(auth()->user()->foto)
                    <img src="{{ Storage::disk('public')->url(auth()->user()->foto) }}" alt="Foto profil" class="h-10 w-10 rounded-full object-cover">
                    @else
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    @endif
                <div class="hidden sm:block">
                    <p class="max-w-40 truncate text-sm font-bold">{{ auth()->user()->name }}</p>
                    <p class="mt-0.5 text-xs text-slate-500"> {{ auth()->user()->role === 'admin' ? 'ADMINISTRATOR' : 'WARGA' }}</p>
                </div>
            </div>
        </header>
        <details class="template-mobile-menu">
            <summary>Menu navigasi</summary>
            @if(auth()->user()->role === 'warga')
            <nav aria-label="Navigasi seluler">
                <a href="{{ route('warga.dashboard') }}" aria-current="page"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition bg-blue-50 text-blue-700">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="warga-pengaduan.html" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition text-slate-500 hover:bg-slate-50 hover:text-slate-900">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M20 7h-3a2 2 0 0 1-2-2V2"></path>
                        <path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"></path>
                        <path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"></path>
                    </svg>
                    Pengaduan Saya
                </a>
                <a href="warga-buat-pengaduan.html" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition text-slate-500 hover:bg-slate-50 hover:text-slate-900">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M8 12h8"></path>
                        <path d="M12 8v8"></path>
                    </svg>
                    Buat Pengaduan
                </a>
                <a href="{{ route('profile') }}" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition text-slate-500 hover:bg-slate-50 hover:text-slate-900">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linzejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="8" r="5"></circle>
                        <path d="M20 21a8 8 0 0 0-16 0"></path>
                    </svg>
                    Profil Saya
                </a>
            </nav>
            @else
            <nav aria-label="Navigasi seluler">
                <a href="admin-dashboard.html" aria-current="page"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition bg-blue-50 text-blue-700">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="admin-pengaduan.html" aria-current="false"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition text-slate-500 hover:bg-slate-50 hover:text-slate-900">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M20 7h-3a2 2 0 0 1-2-2V2"></path>
                        <path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"></path>
                        <path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"></path>
                    </svg>
                    Semua Pengaduan
                </a>
            </nav>
            @endif
        </details>

        <main id="main-content" class="mx-auto min-h-[calc(100vh-156px)] max-w-7xl px-5 py-8 sm:px-9 sm:py-10">
            <!-- MULAI KONTEN HALAMAN: salin bagian ini ke view halaman. -->
            @yield('content')
            <!-- AKHIR KONTEN HALAMAN -->
        </main>
        <footer
            class="flex flex-wrap justify-between gap-2 border-t border-slate-200 px-5 py-5 text-xs text-slate-400 sm:px-9">
            <p>© 2026 E-Report</p>
            <p>Suara Warga, Langkah Perubahan.</p>
        </footer>
    </div>
</body>

</html>