@extends('layouts.app')

@section('content')
<div>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Pengaduan Saya
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Semua pengaduan dan perkembangannya dalam satu tempat.
            </p>
        </div>

     

        <a href="{{ route('laporan.create') }}"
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

    @if (session('success'))
         <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-600 border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    {{-- filter pencarian dan status --}}
    <form method="GET" action="{{ route('laporan.index') }}"
        class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row">
        {{-- filter search --}}
        <div class="relative flex-1">
            <label for="search" class="sr-only">Cari pengaduan</label>
            <span class="pointer-events-none absolute top-3.5 left-3 text-slate-400">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
            </span>
            <input id="search" type="search" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul pengaduan…"
                class="w-full rounded-xl border border-slate-200 py-3 pr-4 pl-10 text-sm" />
        </div>
        {{-- filter status --}}
        <div class="flex items-center gap-2">
            <label for="status" class="sr-only">Filter status</label>
            <select id="status" name="status"
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 sm:w-48">
                <option value="">Semua status</option>
                <option value="pending">Menunggu</option>
                <option value="proses">Sedang Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
            <button type="submit"
                class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800 transition">Filter
            </button>
            @if($search || $status)
                <a href="{{ route('laporan.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Reset</a>
            @endif
            </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        @if($laporans->isEmpty())
        <p class="mt-4 text-base font-semibold text-slate-700">belum ada pengaduan ditemukan</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-slate-50 text-xs text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">ID / Judul Pengaduan</th>
                        <th class="px-4 py-4 font-medium">Tanggal Kejadian</th>
                        <th class="px-4 py-4 font-medium">Tanggal Pengajuan</th>
                        <th class="px-4 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($laporans as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="max-w-xs px-6 py-5">
                            <p class="text-[10px] font-bold tracking-wider text-slate-400">
                                # {{ str_pad($item->id, '5', '0', STR_PAD_LEFT) }}
                            </p>
                            <a href="warga-detail-pengaduan.html"
                                class="mt-1 block truncate font-semibold text-slate-800 hover:text-blue-600">
                               {{ $item->judul}}
                            </a>
                        </td>
                        <td class="px-4 py-5 text-xs text-slate-500">{{ $item->tanggal }}</td>
                        <td class="px-4 py-5 text-xs text-slate-500">{{ $item->created_at }}</td>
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
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}  ring-1 ring-inset">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('laporan.show', $item) }}" aria-label=""
                                    title="Detail"
                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true" focusable="false">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                        </path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>
                               
                                @if ($item->status === 'pending')
                                    <a href="{{ route('laporan.edit', $item) }}" aria-label=""
                                        title="Edit"
                                        class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600">
                                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true" focusable="false">
                                            <path
                                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z">
                                            </path>
                                            <path d="m15 5 4 4"></path>
                                        </svg>
                                    </a>
                                   <form action="{{ route('laporan.destroy', $item) }}" method="POST" onsubmit="return confirm('yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                     <button aria-label="" title="Hapus"
                                        class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-red-50 hover:text-red-600"
                                        type="submit">
                                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true" focusable="false">
                                            <path d="M3 6h18"></path>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                            <line x1="10" x2="10" y1="11" y2="17"></line>
                                            <line x1="14" x2="14" y1="11" y2="17"></line>
                                        </svg>
                                    </button>
                                   </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-6 py-4">
            <p class="text-xs text-slate-400">{{ method_exists($laporans, 'total') ? $laporans->total() : count($laporans)}} pengaduan</p>

            @if(method_exists($laporans, 'hasPages') && $laporans->hasPages())
                <div>
                    {{ $laporans->links() }}
                </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection