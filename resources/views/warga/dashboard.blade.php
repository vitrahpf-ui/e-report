@extends('layouts.app')

@section('content')
<div>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Selamat Datang, Rani Putri!
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Terima kasih telah peduli. Mari wujudkan lingkungan yang lebih baik.
            </p>
        </div>
        <a href="{{route('laporan.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true" focusable="false">
                <path d="M5 12h14"></path>
                <path d="M12 5v14"></path>
            </svg>
            Buat Pengaduan
        </a>
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-slate-500">Total Pengaduan</span>
                <span class="rounded-xl p-2.5 bg-slate-100 text-slate-600">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M20 7h-3a2 2 0 0 1-2-2V2"></path>
                        <path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"></path>
                        <path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{number_format($total)}}</p>
            <p class="mt-2 text-xs text-slate-400">Pengaduan tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-slate-500">Menunggu</span>
                <span class="rounded-xl p-2.5 bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16.5 12"></polyline>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{   $stats['pending']}}</p>
            <p class="mt-2 text-xs text-slate-400">Pengaduan tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-slate-500">Sedang Diproses</span>
                <span class="rounded-xl p-2.5 bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{   $stats['proses']}}</p>
            <p class="mt-2 text-xs text-slate-400">Pengaduan tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-slate-500">Selesai</span>
                <span class="rounded-xl p-2.5 bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{   $stats['selesai']}}</p>
            <p class="mt-2 text-xs text-slate-400">Pengaduan tercatat</p>
        </div>
    </div>
    <div
        class="mb-8 flex flex-col gap-6 rounded-2xl border border-blue-100 bg-blue-50/70 p-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-4">
            <span class="hidden rounded-xl bg-white p-3 text-blue-600 sm:inline-flex">
                <svg class="h-7 w-7 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="m3 11 18-5v12L3 14v-3z"></path>
                    <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                </svg>
            </span>
            <div>
                <h2 class="font-display font-bold text-blue-950">
                    Lihat masalah di sekitar Anda?
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-blue-800/70">
                    Jalan rusak, lampu mati, atau fasilitas umum bermasalah. Suara Anda
                    membantu kami bertindak.
                </p>
            </div>
        </div>
        <a href="{{route('laporan.create') }}"
            class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-blue-600">
            Sampaikan sekarang
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true" focusable="false">
                <path d="M5 12h14"></path>
                <path d="m12 5 7 7-7 7"></path>
            </svg>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
            <div>
                <h2 class="font-display font-bold">Pengaduan Terbaru</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Perkembangan terbaru dari pengaduan Anda
                </p>
            </div>
            <a href="{{route('laporan.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-blue-600">
                Lihat semua
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[580px] text-left text-sm">
                <thead class="bg-slate-50/70 text-xs text-slate-400">
                    <tr>
                        <th class="px-6 py-3 font-medium">Pengaduan</th>
                        <th class="px-4 py-3 font-medium">Tanggal Pengajuan</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recent as $item)
                    <tr class="hover:bg-slate-50/60">
                        <td class="max-w-xs px-6 py-5">
                            <p class="truncate font-semibold text-slate-800">
                               {{$item->judul}}
                            </p>
                            <p class="mt-1 text-xs text-slate-400"># {{ str_pad($item->id, 5, '0', STR_PAD_LEFT)}}</p>
                        </td>
                        <td class="px-4 py-5 text-xs text-slate-500">{{ $item->created_at}}</td>
                        <td class="px-4 py-5">
                            @php
                                    $statusClass = match($item->status) {
                                        'pending' => 'bg-amber-50 text-amber-800 ring-amber-200',
                                        'proses' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                        'selesai' => 'bg-green-50 text-green-700 ring-green-200',
                                        // default kl bkn ketiganya, nampilin abu abu
                                        default => 'bg-slate-50 text-slate-700 ring-slate-200',
                                    }
                                @endphp
                            <span
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{$item->status}}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{route('laporan.show', $item)}}"
                                class="inline-flex items-center gap-1 text-xs font-bold text-blue-600">
                                Detail
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M7 7h10v10"></path>
                                    <path d="M7 17 17 7"></path>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                  
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-7 flex items-center gap-2 text-xs text-slate-400">
        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M12 16v-4"></path>
            <path d="M12 8h.01"></path>
        </svg>
        Pengaduan dapat diedit atau dihapus selama berstatus menunggu.
    </div>
</div>
@endsection