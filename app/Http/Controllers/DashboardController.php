<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKeluarga;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $stats = [
                'total_pengaduan' => Pengaduan::count(),
                'diajukan' => Pengaduan::where('status', Pengaduan::STATUS_DIAJUKAN)->count(),
                'diproses' => Pengaduan::where('status', Pengaduan::STATUS_DIPROSES)->count(),
                'selesai' => Pengaduan::where('status', Pengaduan::STATUS_SELESAI)->count(),
                'total_kk' => User::where('role', User::ROLE_WARGA)->count(),
                'total_anggota' => AnggotaKeluarga::count(),
            ];

            $pengaduanTerbaru = Pengaduan::with(['pelapor', 'timelines.aktor'])
                ->latest()
                ->take(5)
                ->get();
        } else {
            $baseQuery = Pengaduan::where('user_id', $user->id);

            $stats = [
                'total_pengaduan' => (clone $baseQuery)->count(),
                'diajukan' => (clone $baseQuery)->where('status', Pengaduan::STATUS_DIAJUKAN)->count(),
                'diproses' => (clone $baseQuery)->where('status', Pengaduan::STATUS_DIPROSES)->count(),
                'selesai' => (clone $baseQuery)->where('status', Pengaduan::STATUS_SELESAI)->count(),
                'total_anggota' => $user->anggotaKeluarga()->count(),
            ];

            $pengaduanTerbaru = Pengaduan::with(['timelines.aktor'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', compact('user', 'stats', 'pengaduanTerbaru'));
    }
}
