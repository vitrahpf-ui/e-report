@extends('layouts.app')

@section('content')
<!-- MULAI KONTEN HALAMAN: salin bagian ini ke view halaman. -->
<div>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Dashboard Administrator
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Pantau pengaduan dan tindak lanjuti kebutuhan warga.
            </p>
        </div>
        <a href="{{ route('admin.laporan.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
            Kelola Pengaduan
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true" focusable="false">
                <path d="M5 12h14"></path>
                <path d="m12 5 7 7-7 7"></path>
            </svg>
        </a>
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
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
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{ $total }}</p>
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
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{ $stats['pending'] }}</p>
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
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{ $stats['proses'] }}</p>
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
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{ $stats['selesai'] }}</p>
            <p class="mt-2 text-xs text-slate-400">Pengaduan tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-slate-500">Warga Terdaftar</span>
                <span class="rounded-xl p-2.5 bg-violet-50 text-violet-600">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-display text-3xl font-bold tracking-tight">{{ $citizens }}</p>
            <p class="mt-2 text-xs text-slate-400">Akun warga aktif</p>
        </div>
    </div>

    <div class="mb-8 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="font-display font-bold">Ringkasan Status Pengaduan</h2>
            <p class="mt-1 text-xs text-slate-400">Distribusi seluruh pengaduan yang masuk</p>
            <div class="mt-7 space-y-6">
                @foreach ([

                'pending' => ['menunggu', 'bg-amber-400'],
                'proses' => ['sedang diproses', 'bg-blue-500'],
                'selesai' => ['selesai', 'bg-emerald-500']

                ] as $statusKey => [$statusLabel, $statusColor])

                @php
                $jumlah = $stats[$statusKey] ?? 0;
                $persen = $total > 0 ? round(($jumlah / $total) * 100) : 0;
                
                @endphp
                <div>
                    <div class="mb-2 flex justify-between text-xs">
                        <span class="text-slate">{{ $statusLabel }}</span>
                        <span class="font-bold">
                            {{ $jumlah }}
                            <span class="ml-2 font-normal text-slate-400">({{$persen}}%)</span>
                        </span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-100" role="meter" aria-label="Menunggu"
                        aria-valuenow="1" aria-valuemin="0" aria-valuemax="3">
                        <div class="h-full rounded-full {{ $statusColor }}" style="width: {{ $persen }}%"></div>
                    </div>
                </div>

                @endforeach
               
            </div>
        </section>

        <section class="flex flex-col justify-between rounded-2xl bg-blue-950 p-7 text-white">
            <span class="mb-5 inline-flex w-fit rounded-xl bg-white/10 p-3 text-blue-200">
                <svg class="h-7 w-7 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <path d="M12 11h4"></path>
                    <path d="M12 16h4"></path>
                    <path d="M8 11h.01"></path>
                    <path d="M8 16h.01"></path>
                </svg>
            </span>
            <div>
                <p class="font-display text-xl font-bold">1 pengaduan menunggu</p>
                <p class="mt-3 text-sm leading-7 text-blue-200">
                    Tinjau laporan yang masuk dan mulai penanganan untuk membantu warga.
                </p>
            </div>
            <a href="{{ route('admin.laporan.index') }}"
                class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-white">
                Tinjau pengaduan
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </a>
        </section>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
            <div>
                <h2 class="font-display font-bold">Pengaduan Terbaru</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Perkembangan terbaru dari pengaduan Anda
                </p>
            </div>
            <a href="{{ route('admin.laporan.index') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-blue-600">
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
                                {{ $item->judul }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400"># {{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </td>
                        <td class="px-4 py-5 text-xs text-slate-500">{{ $item->created_at }}</td>
                        <td class="px-4 py-5">
                            @php
                            $statusClass = match($item->status) {
                            'pending' => 'bg-amber-50 text-amber-800 ring-amber-200',
                            'proses' => 'bg-blue-50 text-blue-700 ring-blue-200',
                            'selesai' => 'bg-green-50 text-green-700 ring-green-200',
                            default => 'bg-slate-50 text-slate-700 ring-slate-200',
                            };
                            @endphp
                            <span
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }} ring-1 ring-inset">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('admin.laporan.show', $item) }}"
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
</div>
<!-- AKHIR KONTEN HALAMAN -->
@endsection
