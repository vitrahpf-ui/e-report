<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
     public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $query = Laporan::with('pelapor');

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
        return view('admin.laporan.index', compact('laporans', 'search', 'status'));
    }

    public function show($id)
    {
        $laporan = Laporan::with('pelapor')->findOrFail($id);
        return view('admin.laporan.show', compact('laporan'));
    }

    public function updateStatus(Request $request,  $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,proses,selesai',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update($data);
        return redirect()->route('admin.laporan.show', $laporan->id)->with('success', 'Status laporan berhasil diperbarui');
        
    }
}
