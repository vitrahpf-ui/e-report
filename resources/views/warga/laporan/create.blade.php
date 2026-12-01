@extends('layouts.app')

@section('content')

<!-- MULAI KONTEN HALAMAN: salin bagian ini ke view halaman. -->
<div>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Buat Pengaduan
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Sampaikan masalah dengan jelas agar dapat ditindaklanjuti.
            </p>
        </div>
    </div>
    <div class="grid items-start gap-6 lg:grid-cols-[1fr_300px]">
        <!-- FORM STATIS: save — tambahkan form dan aksi saat praktik. -->
        <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data"  class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            @csrf
            <h2 class="mb-6 font-display text-lg font-bold">Informasi Pengaduan</h2>
               @if (session('success'))
            <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-600 border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif

            <div class="space-y-6">
                <div>
                    <label for="judul" class="mb-2 block text-sm font-semibold text-slate-700">
                        Judul pengaduan
                    </label>
                    <input type="text" id="judul" name="judul" aria-describedby="judul-help"
                        placeholder="Contoh: Lampu jalan mati di Jalan Melati" maxlength="255" required=""
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 read-only:bg-slate-50" />
                    <p id="judul-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                        Gunakan judul singkat yang menggambarkan masalah.
                    </p>
                </div>
                <div>
                    <label for="detail" class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi pengaduan
                    </label>
                    <textarea id="detail" name="detail" aria-describedby="detail-help" rows="6"
                        placeholder="Ceritakan masalah secara jelas, termasuk lokasi dan dampaknya bagi warga…"
                        maxlength="10000" required=""
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 min-h-32"></textarea>
                    <p id="detail-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                        Jelaskan lokasi kejadian dalam deskripsi. Maksimal 10.000 karakter.
                    </p>
                </div>
                <div>
                    <label for="tanggal" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal kejadian
                    </label>
                    <input type="date" id="tanggal" name="tanggal" required="" value="{{ old('tanggal', $tanggal) }}"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 read-only:bg-slate-50 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-blue-700" />
                </div>
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5">
                    <div>
                        <label for="foto" class="mb-2 block text-sm font-semibold text-slate-700">
                            Foto bukti (opsional)
                        </label>
                        <input type="file" id="foto" name="foto" aria-describedby="foto-help"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 read-only:bg-slate-50 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-blue-700" />
                        <p id="foto-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                            JPG, PNG, atau WebP. Maksimal 2 MB. Pilih foto yang memperjelas
                            pengaduan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="warga-pengaduan.html"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                    <span>Kirim Pengaduan</span>

                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path
                            d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z">
                        </path>
                        <path d="m21.854 2.147-10.94 10.939"></path>
                    </svg>
                </button>
            </div>
        </form>
        <aside class="rounded-2xl border border-blue-100 bg-blue-50/60 p-6">
            <svg class="h-5 w-5 shrink-0 mb-4 h-7 w-7 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path
                    d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5">
                </path>
                <path d="M9 18h6"></path>
                <path d="M10 22h4"></path>
            </svg>
            <h2 class="font-display font-bold text-blue-950">Pengaduan yang baik</h2>
            <ul class="mt-4 space-y-4 text-sm leading-6 text-slate-600">
                <li>Jelaskan masalah dan lokasi kejadian secara spesifik.</li>
                <li>Sertakan foto yang relevan bila tersedia.</li>
                <li>Gunakan bahasa yang sopan dan informasi yang benar.</li>
                <li>Hindari mencantumkan data pribadi orang lain.</li>
            </ul>
            <p class="mt-6 border-t border-blue-100 pt-4 text-xs leading-6 text-blue-700">
                Pengaduan Anda akan berstatus menunggu setelah dikirim.
            </p>
        </aside>
    </div>
</div>
<!-- AKHIR KONTEN HALAMAN -->
@endsection