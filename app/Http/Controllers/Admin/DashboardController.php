<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending' => Laporan::where('status', 'pending')->count(),
            'proses' => Laporan::where('status', 'proses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
        ];

        $total = array_sum($stats);
        $citizens = User::where('role', 'warga')->count();
        $recent = Laporan::with('pelapor')->latest()->orderByDesc('id')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'total', 'citizens', 'recent'));
    }
}
