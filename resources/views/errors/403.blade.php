<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="theme-color" content="#2563eb" />
        <title>Akses Dibatasi · Suara Warga, Langkah Perubahan</title>
        <link rel="icon" href="assets/favicon.svg" type="image/svg+xml" />

        <link rel="stylesheet" href="asset{{'assets/style.css'}}" />
    </head>
    <body class="flex min-h-screen items-center justify-center bg-slate-50 px-6 font-sans text-slate-900">
        <!-- TEMPLATE HTML STATIS — data contoh, tanpa backend atau JavaScript. -->
        <main class="max-w-md text-center">
            <div class="mb-10">
                <a
                    href="landing-page.html"
                    class="inline-flex items-center gap-2.5 font-display text-xl font-extrabold tracking-tight text-slate-900"
                >
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white"
                    >
                        <svg
                            class="h-6 w-6 shrink-0"
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            focusable="false"
                        >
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
            <p class="font-display text-7xl font-extrabold text-blue-200">403</p>
            <h1 class="mt-6 font-display text-2xl font-bold">Akses halaman dibatasi</h1>
            <p class="mt-4 text-sm leading-7 text-slate-500">
                Anda tidak memiliki izin untuk mengakses atau mengubah informasi ini.
            </p>
            <a
                href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard')) : route('home') }}
                 }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700 mt-8"
            >
                Kembali ke Beranda
            </a>
        </main>
    </body>
</html>
