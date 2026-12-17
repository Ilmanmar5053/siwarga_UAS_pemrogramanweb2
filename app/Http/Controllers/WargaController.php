<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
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

    public function edit(User $user): View
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        return view('warga.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id)],
            'no_kk' => ['required', 'digits:16'],
            'blok_rumah' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'min:10', 'max:20'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], [
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'no_kk.digits' => 'Nomor KK harus terdiri dari tepat 16 digit angka.',
            'blok_rumah.required' => 'Blok / Nomor rumah wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
        ]);

        $data = [
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'no_kk' => $validated['no_kk'],
            'blok_rumah' => $validated['blok_rumah'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('warga.index')
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        foreach ($user->pengaduan as $pengaduan) {
            if ($pengaduan->foto_bukti) {
                Storage::disk('public')->delete($pengaduan->foto_bukti);
            }
        }

        $user->delete();

        return redirect()
            ->route('warga.index')
            ->with('success', 'Data warga berhasil dihapus.');
    }
}
