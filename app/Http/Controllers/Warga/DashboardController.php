<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'pending' => $user->laporans()->where('status', 'pending')->count(),
            'proses'  => $user->laporans()->where('status', 'proses')->count(),
            'selesai' => $user->laporans()->where('status', 'selesai')->count(),
        ];

        $total = array_sum($stats);
        $recent = $user->laporans()->latest()->limit(5)->get();

        return view('warga.dashboard', compact('stats', 'total', 'recent'));
    }
}