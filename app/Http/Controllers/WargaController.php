<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WargaController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', User::ROLE_WARGA)
            ->withCount(['anggotaKeluarga', 'pengaduan']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('blok_rumah', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('no_kk', 'like', "%{$search}%");
            });
        }

        $warga = $query->orderBy('blok_rumah')->paginate(10)->withQueryString();

        return view('warga.index', compact('warga'));
    }

    public function show(User $user): View
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        $user->load(['anggotaKeluarga', 'pengaduan' => fn ($q) => $q->latest()]);

        return view('warga.show', compact('user'));
    }
}
