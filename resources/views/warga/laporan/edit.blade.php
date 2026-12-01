@extends('layouts.app')

@section('content')
<div>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Edit Pengaduan
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Perubahan hanya dapat dilakukan selama pengaduan menunggu peninjauan.
            </p>
        </div>
    </div>
    <!-- FORM STATIS: save — tambahkan form dan aksi saat praktik. -->
    <form method="POST" action="{{ route('laporan.update', $laporan) }}" enctype="multipart/form-data" class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="judul" class="mb-2 block text-sm font-semibold text-slate-700">
                    Judul pengaduan
                </label>
                <input type="text" id="judul" name="judul" aria-describedby="judul-help"
                    placeholder="Contoh: Lampu jalan mati di Jalan Melati" maxlength="255" required=""
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 read-only:bg-slate-50"
                    value="{{ $laporan->judul }}" />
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
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 min-h-32">
                    {{ $laporan->detail }}
                    </textarea>
                <p id="detail-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                    Jelaskan lokasi kejadian dalam deskripsi. Maksimal 10.000 karakter.
                </p>
            </div>
            <div>
                <label for="tanggal" class="mb-2 block text-sm font-semibold text-slate-700">
                    Tanggal kejadian
                </label>
                <input type="date" id="tanggal" name="tanggal" required=""
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-3 focus:ring-blue-50 read-only:bg-slate-50 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-blue-700"
                    value="{{ $laporan->tanggal }}" />
            </div>
            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5">
                <div>
                    <label for="foto" class="mb-2 block text-sm font-semibold text-slate-700">
                        Foto bukti (opsional)
                    </label>
                    @if ($laporan->foto)
                        <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <img src="{{ Storage::disk('public')->url($laporan->foto) }}" alt="Foto saat ini" class="h-16 w-16 rounded-lg object-cover">
                        <div class="text-xs text-slate-500">
                            <p class="font-semibold text-slate-700">Foto saat ini terlampir</p>
                            <p>Unggah foto baru di bawah jika ingin menggantinya.</p>
                        </div>
                    </div>
                    @endif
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
            <a href="warga-detail-pengaduan.html"
                class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition bg-blue-600 text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection