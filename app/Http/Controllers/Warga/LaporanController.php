<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $query = $request->user()->laporans();

        // filter data laporan berdasarkan search
        if ($search !== ''){
            $query->where(function ($query) use ($search): void {
                $query->where('judul', 'like', "%{$search}%")
                ->orWhere('detail', 'like', "%{$search}%");
            });
        }

        // filter data laporan berdasarkan status
        if (in_array($status, ['pending', 'proses', 'selesai'], true)) {
            $query->where('status', $status);
        }

        $laporans = $query->latest()->orderByDesc('id')->paginate(10)->withQueryString();
        return view('warga.laporan.index', compact('laporans', 'search', 'status'));
    }

    public function create()
    {
        return view('warga.laporan.create', [
            'tanggal' => today()->format('Y-m-d'),
        ]);
    }

     public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'detail' => 'required|string|max:10000',
            'tanggal' => 'required|date_format:Y-m-d|before_or_equal:today',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('foto')) {
            $photoPath = $request->file('foto')->store('laporan', 'public');
        }

        // Langsung buat dan simpan data laporan
        $laporan = new Laporan([
            'pelapor_id' => $request->user()->id,
            'judul' => $data['judul'],
            'detail' => $data['detail'],
            'tanggal' => $data['tanggal'],
            'foto' => $photoPath,
            'status' => 'pending',
        ]);
        
        $laporan->save();

        return redirect()->route('laporan.index', $laporan)
            ->with('success', 'Pengaduan berhasil dikirim. Kami akan segera meninjaunya.');
    }

    public function show($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('warga.laporan.show', compact('laporan'));
    }

     public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('warga.laporan.edit', compact('laporan'));
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id); //cari data lama yg mau di update

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'detail' => 'required|string|max:10000',
            'tanggal' => 'required|date_format:Y-m-d|before_or_equal:today',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
           if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
                Storage::disk('public')->delete($laporan->foto);
           }
           $data['foto'] = $request->file('foto')->store('laporan', 'public');
           
           
        }

        $laporan->update($data);

        return redirect()->route('laporan.index')
        ->with('success', 'berhasil diupdate');
    }

    public function destroy($id){
        $laporan = Laporan::findOrfail($id);
         if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
                Storage::disk('public')->delete($laporan->foto);
           }
        $laporan->delete();
         return redirect()->route('laporan.index')
        ->with('success', 'berhasil dihapus');
        
    }
}