@extends('layouts.app')

@section('content')
<div>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Detail Pengaduan
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Pantau dan lihat informasi lengkap pengaduan Anda.
            </p>
        </div>
        <a href="{{ route('laporan.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true" focusable="false">
                <path d="m12 19-7-7 7-7"></path>
                <path d="M19 12H5"></path>
            </svg>
            Kembali
        </a>
    </div>
    @if (session('success'))
         <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-600 border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    <div class="grid items-start gap-6 lg:grid-cols-[1fr_300px]">
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 p-6 sm:p-8">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs font-bold tracking-wider text-slate-400">
                        PENGADUAN # {{ str_pad($laporan->id, '5', '0', STR_PAD_LEFT) }}
                    </span>
                    @php
                    $statusClass = match($laporan->status) {
                    'pending' => 'bg-amber-50 text-amber-800 ring-amber-200',
                    'proses' => 'bg-blue-50 text-blue-700 ring-blue-200',
                    'selesai' => 'bg-green-50 text-green-700 ring-green-200',

                    default => 'bg-slate-50 text-slate-700 ring-slate-200',
                    }
                    @endphp
                    <span
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}  ring-1 ring-inset ">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{$laporan->status}}
                    </span>
                </div>
                <h2 class="font-display text-2xl leading-snug font-bold break-words">
                    {{ $laporan->judul }}
                </h2>
                <div class="mt-6 grid gap-4 text-xs text-slate-500 sm:grid-cols-2">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="M8 14h.01"></path>
                            <path d="M12 14h.01"></path>
                            <path d="M16 14h.01"></path>
                            <path d="M8 18h.01"></path>
                            <path d="M12 18h.01"></path>
                            <path d="M16 18h.01"></path>
                        </svg>
                        <span>
                            Kejadian:
                            <strong class="font-medium text-slate-700">
                                {{ $laporan->tanggal }}
                            </strong>
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16.5 12"></polyline>
                        </svg>

                        <span>Diajukan: {{ $laporan->created_at }}</span>
                    </div>
                </div>
            </div>
            <div class="p-6 sm:p-8">
                <h3 class="mb-4 text-sm font-bold">Deskripsi Pengaduan</h3>
                <p class="text-sm leading-8 break-words whitespace-pre-line text-slate-600">
                    {{ $laporan->detail }}
                </p>
                <h3 class="mt-8 mb-4 text-sm font-bold">Foto Bukti</h3>
                @if($laporan->foto)
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-900">
                    <img src="{{ Storage::disk('public')->url($laporan->foto) }}" alt="Foto bukti pengaduan"
                        class="w-full max-h-[500px] object-contain">
                </div>
                @else
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-5 text-sm text-slate-400">
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect>
                        <circle cx="9" cy="9" r="2"></circle>
                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                    </svg>
                    Tidak ada foto bukti dilampirkan.
                </div>
                @endif
            </div>
        </article>
        <aside class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="font-display font-bold">Progres Pengaduan</h2>
                <div class="mt-6 space-y-6">
                    @php
                    $isPendingActive = $laporan->status === 'pending';
                    $isProsesActive = $laporan->status === 'proses';
                    $isSelesaiActive = $laporan->status === 'selesai';
                    @endphp

                    {{-- menunggu --}}
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $isPendingActive ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-300' }}">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16.5 12"></polyline>
                            </svg>
                        </span>
                        <p class="text-xs font-semibold {{ $isPendingActive ? 'text-slate-700' : 'text-slate-400' }}">
                            Menunggu Peninjauan
                            @if($isPendingActive)
                            <span class="mt-1 block text-[10px] font-normal text-blue-600">
                                Tahap saat ini
                            </span>
                            @endif
                        </p>
                    </div>

                    {{-- diproses --}}
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $isProsesActive ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-300' }}">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                            </svg>
                        </span>
                        <p class="text-xs font-semibold {{ $isProsesActive ? 'text-slate-700' : 'text-slate-400' }}">
                            Sedang Diproses
                            @if($isProsesActive)
                            <span class="mt-1 block text-[10px] font-normal text-blue-600">
                                Tahap saat ini
                            </span>
                            @endif
                        </p>
                    </div>

                    {{-- selesai --}}
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $isSelesaiActive ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-300' }}">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </span>
                        <p class="text-xs font-semibold {{ $isSelesaiActive ? 'text-slate-700' : 'text-slate-400' }}">
                            Selesai Ditangani
                            @if($isSelesaiActive)
                            <span class="mt-1 block text-[10px] font-normal text-blue-600">
                                Tahap saat ini
                            </span>
                            @endif
                        </p>
                    </div>
                </div>
                <p class="mt-6 rounded-xl bg-slate-50 p-4 text-xs leading-6 text-slate-500">
                    @if($laporan->status === 'pending')
                    Pengaduan menunggu peninjauan admin.
                    @elseif($laporan->status === 'proses')
                    Pengaduan sedang diproses.
                    @else
                    Pengaduan selesai ditangani.
                    @endif
                </p>
            </section>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="font-display font-bold">Tindak Lanjut</h2>
                <p class="mt-3 text-xs leading-6 text-slate-500">
                    Perbarui status sesuai penanganan yang telah dilakukan.
                </p>
                
                <!-- tombol pending -->
                @if($laporan->status ==='pending')
                <form action="{{ route('admin.laporan.status', $laporan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="proses" >
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700 mt-4 w-full">
                        Mulai Proses
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>

                </button>

                @elseif($laporan->status ==='proses')
                <form action="{{ route('admin.laporan.status', $laporan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                <input type="hidden" name="status" value="selesai" >
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700 mt-4 w-full">
                    Tandai Selesai
                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </button>
    
                </form>

                @else
                <div
                  class="mt-4 rounded-2xl bg-emerald-50 p-4 text-xs font-semibold text-emerald-800"
                >
                  Pengaduan telah selesai ditangani.
                </div>
                @endif
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="mb-5 font-display font-bold">Informasi Pelapor</h2>
                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="mb-1 text-xs text-slate-400">Nama lengkap</dt>
                        <dd class="leading-6 break-words text-slate-700">
                            {{ $laporan->pelapor->name }}
                        </dd>
                    </div>
                    <div>
                        <dt class="mb-1 text-xs text-slate-400">Email</dt>
                        <dd class="leading-6 break-words text-slate-700">
                            {{ $laporan->pelapor->email }}
                        </dd>
                    </div>
                    <div>
                        <dt class="mb-1 text-xs text-slate-400">Nomor WhatsApp</dt>
                        <dd class="leading-6 break-words text-slate-700">
                            {{ $laporan->pelapor->no_wa }}
                        </dd>
                    </div>
                    <div>
                        <dt class="mb-1 text-xs text-slate-400">Alamat</dt>
                        <dd class="leading-6 break-words text-slate-700">
                            {{ $laporan->pelapor->alamat }}
                        </dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
</div>
@endsection
