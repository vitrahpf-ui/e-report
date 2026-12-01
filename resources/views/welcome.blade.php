<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2563eb">
    <title>Beranda · Suara Warga, Langkah Perubahan</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">

    <meta name="description"
        content="E-Report membantu warga menyampaikan pengaduan lingkungan dengan mudah dan memantau penanganannya secara transparan.">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-white font-sans text-slate-900 antialiased">
    <!-- TEMPLATE HTML STATIS — data contoh, tanpa backend atau JavaScript. -->
    <header class="border-b border-slate-100">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-5 lg:px-10"
            aria-label="Navigasi beranda">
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
            <div class="hidden items-center gap-8 text-sm text-slate-500 md:flex">
                <a href="#tentang" class="hover:text-blue-600">Tentang E-Report</a>
                <a href="#cara-kerja" class="hover:text-blue-600">Cara Melapor</a>
                <a href="#status" class="hover:text-blue-600">Status Pengaduan</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->isadmin() ? route('admin.dashboard') : route('warga.dashboard') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                        Dashboard
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-2 text-sm font-bold text-slate-600">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                        Daftar
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M7 7h10v10"></path>
                            <path d="M7 17 17 7"></path>
                        </svg>
                    </a>
                @endauth
            </div>
        </nav>
    </header>
    <main>
        <section class="relative overflow-hidden bg-slate-50/70">
            <div
                class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 lg:grid-cols-[1.05fr_1fr] lg:gap-16 lg:px-10 lg:py-24">
                <div>
                    <div
                        class="mb-7 inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                        RUANG ASPIRASI &amp; PENGADUAN WARGA
                    </div>
                    <h1 class="font-display text-4xl leading-[1.17] font-extrabold tracking-tight sm:text-6xl">
                        Suara Warga,
                        <br>
                        Langkah
                        <span class="text-blue-600">Perubahan.</span>
                    </h1>
                    <p class="mt-6 max-w-lg text-base leading-8 text-slate-500">
                        Laporkan permasalahan di lingkungan sekitar dengan mudah, cepat, dan transparan
                        melalui E-Report.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700 px-6 py-3.5">
                            Mulai Buat Pengaduan
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="#cara-kerja"
                            class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 py-3.5">
                            Pelajari Cara Kerjanya
                        </a>
                    </div>
                    <div class="mt-8 flex items-center gap-2 text-xs text-slate-500">
                        <svg class="h-4 w-4 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z">
                            </path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        Akses pengaduan terbatas untuk Anda dan pengelola.
                    </div>
                </div>
                <div class="relative mx-auto w-full max-w-lg pb-7 lg:pl-5" aria-label="Ilustrasi alur pengaduan">
                    <div class="absolute inset-5 rounded-[32px] bg-blue-100/70"></div>
                    <div
                        class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-blue-950/5">
                        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                            <div class="flex items-center gap-2 text-sm font-bold">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true" focusable="false">
                                        <path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"></path>
                                        <path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"></path>
                                    </svg>
                                </span>
                                Pengaduan Lingkungan
                            </div>
                            <span
                                class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-500">
                                ILUSTRASI
                            </span>
                        </div>
                        <div class="p-6">
                            <div
                                class="relative mb-5 flex h-44 items-center justify-center overflow-hidden rounded-2xl bg-blue-50">
                                <svg viewBox="0 0 400 180" class="h-full w-full" role="img"
                                    aria-label="Ilustrasi lingkungan perkotaan">
                                    <rect width="400" height="180" fill="#eff6ff"></rect>
                                    <circle cx="326" cy="35" r="20" fill="#fde68a"></circle>
                                    <rect y="140" width="400" height="40" fill="#dbeafe"></rect>
                                    <path d="M0 160h400" stroke="#93c5fd" stroke-width="2"></path>
                                    <path d="M0 176h400" stroke="#fff" stroke-width="3" stroke-dasharray="28 18">
                                    </path>
                                    <path d="M55 140V67h58v73M131 140V42h66v98M215 140V82h56v58" fill="#bfdbfe"
                                        stroke="#60a5fa" stroke-width="2"></path>
                                    <path
                                        d="M65 81h12m15 0h12M65 102h12m15 0h12M65 122h12m15 0h12M143 57h14m14 0h14M143 78h14m14 0h14M143 99h14m14 0h14M143 120h14m14 0h14M227 96h12m12 0h12M227 117h12m12 0h12"
                                        stroke="#60a5fa" stroke-width="5"></path>
                                    <path d="M310 140V99m0-12V60h29" stroke="#475569" stroke-width="4"
                                        fill="none"></path>
                                    <path d="M330 60h17" stroke="#fbbf24" stroke-width="7" stroke-linecap="round">
                                    </path>
                                    <path d="M35 140v-30m0-8V85" stroke="#059669" stroke-width="5"></path>
                                    <circle cx="35" cy="92" r="17" fill="#6ee7b7"></circle>
                                    <path d="M365 140v-30" stroke="#059669" stroke-width="5"></path>
                                    <circle cx="365" cy="99" r="21" fill="#6ee7b7"></circle>
                                </svg>
                            </div>
                            <p class="text-[10px] font-bold tracking-widest text-blue-600">
                                CONTOH PENGADUAN
                            </p>
                            <h2 class="mt-2 font-display text-lg font-bold">
                                Lampu jalan perlu perbaikan
                            </h2>
                            <p class="mt-2 text-xs leading-6 text-slate-500">
                                Laporan sederhana. Dampak nyata untuk lingkungan.
                            </p>
                            <div class="mt-5 space-y-4 border-t border-slate-100 pt-5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-emerald-600 bg-emerald-50">
                                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="m9 12 2 2 4-4"></path>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold">Pengaduan diterima</p>
                                        <p class="mt-1 text-[11px] text-slate-400">
                                            Informasi tercatat dengan baik
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-blue-600 bg-blue-50">
                                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold">Dalam penanganan</p>
                                        <p class="mt-1 text-[11px] text-slate-400">
                                            Pengelola menindaklanjuti laporan
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-400 bg-slate-100">
                                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M20 6 9 17l-5-5"></path>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold">Lingkungan lebih nyaman</p>
                                        <p class="mt-1 text-[11px] text-slate-400">
                                            Perubahan dimulai dari kepedulian
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-1 right-2 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-white px-5 py-4 shadow-lg shadow-slate-950/5 sm:-right-4">
                        <span class="rounded-full bg-emerald-50 p-2 text-emerald-600">
                            <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                focusable="false">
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
                        <div>
                            <p class="text-xs font-bold">Kepedulian Anda berarti</p>
                            <p class="mt-1 text-[10px] text-slate-400">
                                Bersama, kita bisa membuat perubahan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="tentang" class="mx-auto max-w-7xl px-6 py-20 lg:px-10">
            <div class="grid gap-8 lg:grid-cols-2">
                <div>
                    <p class="text-xs font-bold tracking-widest text-blue-600">TENTANG E-REPORT</p>
                    <h2 class="mt-4 max-w-lg font-display text-3xl leading-snug font-bold tracking-tight">
                        Lingkungan yang lebih baik,
                        <br>
                        dimulai dari kita.
                    </h2>
                </div>
                <p class="max-w-xl text-base leading-8 text-slate-500">
                    E-Report menjadi jembatan antara warga dan pengelola untuk menangani permasalahan
                    publik. Mulai dari jalan rusak hingga sampah menumpuk, sampaikan masalah di sekitar
                    Anda agar dapat ditindaklanjuti.
                </p>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span class="mb-5 inline-flex rounded-xl bg-blue-50 p-3 text-blue-600">
                        <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                            focusable="false">
                            <path
                                d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z">
                            </path>
                            <path d="m21.854 2.147-10.94 10.939"></path>
                        </svg>
                    </span>
                    <h3 class="font-display text-lg font-bold">Mudah disampaikan</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Buat pengaduan dalam beberapa langkah. Sertakan deskripsi dan foto agar masalah
                        lebih mudah dipahami.
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span class="mb-5 inline-flex rounded-xl bg-blue-50 p-3 text-blue-600">
                        <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                            focusable="false">
                            <path d="M3 7V5a2 2 0 0 1 2-2h2"></path>
                            <path d="M17 3h2a2 2 0 0 1 2 2v2"></path>
                            <path d="M21 17v2a2 2 0 0 1-2 2h-2"></path>
                            <path d="M7 21H5a2 2 0 0 1-2-2v-2"></path>
                            <circle cx="12" cy="12" r="1"></circle>
                            <path
                                d="M18.944 12.33a1 1 0 0 0 0-.66 7.5 7.5 0 0 0-13.888 0 1 1 0 0 0 0 .66 7.5 7.5 0 0 0 13.888 0">
                            </path>
                        </svg>
                    </span>
                    <h3 class="font-display text-lg font-bold">Transparan dipantau</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Ikuti status penanganan pengaduan Anda, mulai dari menunggu peninjauan sampai
                        selesai ditangani.
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span class="mb-5 inline-flex rounded-xl bg-blue-50 p-3 text-blue-600">
                        <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                            focusable="false">
                            <path d="m11 17 2 2a1 1 0 1 0 3-3"></path>
                            <path
                                d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4">
                            </path>
                            <path d="m21 3 1 11h-2"></path>
                            <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"></path>
                            <path d="M3 4h8"></path>
                        </svg>
                    </span>
                    <h3 class="font-display text-lg font-bold">Berdampak bersama</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Bantu pengelola mengenali masalah dan membangun lingkungan yang lebih aman serta
                        nyaman.
                    </p>
                </div>
            </div>
        </section>
        <section id="cara-kerja" class="bg-slate-50 px-6 py-20">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <p class="text-xs font-bold tracking-widest text-blue-600">CARA MELAPOR</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight">
                        Sampaikan dalam tiga langkah.
                    </h2>
                    <p class="mt-4 text-sm text-slate-500">Mudah untuk Anda, berarti untuk lingkungan.</p>
                </div>
                <div class="mt-14 grid gap-10 md:grid-cols-3">
                    <div class="text-center">
                        <span
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-blue-200 bg-white font-display text-lg font-bold text-blue-600">
                            0 1
                        </span>
                        <h3 class="mt-6 font-display font-bold">Buat akun warga</h3>
                        <p class="mx-auto mt-3 max-w-xs text-sm leading-7 text-slate-500">
                            Daftarkan diri menggunakan email dan lengkapi informasi kontak Anda.
                        </p>
                    </div>
                    <div class="text-center">
                        <span
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-blue-200 bg-white font-display text-lg font-bold text-blue-600">
                            0 2
                        </span>
                        <h3 class="mt-6 font-display font-bold">Sampaikan pengaduan</h3>
                        <p class="mx-auto mt-3 max-w-xs text-sm leading-7 text-slate-500">
                            Tuliskan masalah, tanggal kejadian, dan tambahkan foto bukti bila tersedia.
                        </p>
                    </div>
                    <div class="text-center">
                        <span
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-blue-200 bg-white font-display text-lg font-bold text-blue-600">
                            0 3
                        </span>
                        <h3 class="mt-6 font-display font-bold">Pantau perkembangannya</h3>
                        <p class="mx-auto mt-3 max-w-xs text-sm leading-7 text-slate-500">
                            Buka dashboard untuk melihat tindak lanjut pengaduan Anda.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section id="status" class="mx-auto max-w-7xl px-6 py-20 lg:px-10">
            <div class="text-center">
                <p class="text-xs font-bold tracking-widest text-blue-600">STATUS PENGADUAN</p>
                <h2 class="mt-4 font-display text-3xl font-bold tracking-tight">
                    Jelas di setiap tahap.
                </h2>
                <p class="mt-4 text-sm text-slate-500">
                    Ketahui apa yang sedang terjadi pada pengaduan Anda.
                </p>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        Menunggu
                    </span>
                    <p class="mt-5 text-sm leading-7 text-slate-500">
                        Pengaduan menunggu peninjauan admin.
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        Sedang Diproses
                    </span>
                    <p class="mt-5 text-sm leading-7 text-slate-500">Pengaduan sedang ditindaklanjuti.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        Selesai
                    </span>
                    <p class="mt-5 text-sm leading-7 text-slate-500">
                        Pengaduan telah selesai ditangani.
                    </p>
                </div>
            </div>
            <div
                class="mt-20 flex flex-col items-start justify-between gap-7 rounded-3xl bg-blue-950 p-8 text-white sm:p-12 md:flex-row md:items-center">
                <div>
                    <h2 class="font-display text-2xl font-bold sm:text-3xl">
                        Punya kepedulian? Sampaikan.
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-7 text-blue-200">
                        Jadilah bagian dari perubahan untuk lingkungan kita.
                    </p>
                </div>
                <a href="register.html"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition shrink-0 bg-white text-blue-950 shadow-none hover:bg-blue-50">
                    Mulai Sekarang
                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </section>
    </main>
    <footer class="border-t border-slate-100">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 px-6 py-8 lg:px-10">
            <a href="landing-page.html"
                class="inline-flex items-center gap-2.5 font-display text-xl font-extrabold tracking-tight text-slate-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"></path>
                        <path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"></path>
                    </svg>
                </span>
                <span>
                    E-Report
                    <span class="text-blue-600">.</span>
                </span>
            </a>
            <p class="text-xs text-slate-400">© 2026 E-Report. Suara Warga, Langkah Perubahan.</p>
            <a href="#cara-kerja" class="text-xs text-slate-500 hover:text-blue-600">Panduan Pengaduan</a>
        </div>
    </footer>


</body>

</html>