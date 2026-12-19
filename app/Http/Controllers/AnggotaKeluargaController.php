<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKeluarga;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnggotaKeluargaController extends Controller
{
    public function index(Request $request): View
    {
        $anggota = $request->user()
            ->anggotaKeluarga()
            ->orderBy('nama_lengkap')
            ->get();

        return view('anggota-keluarga.index', compact('anggota'));
    }

    public function exportPdf(Request $request): Response
    {
        $user = $request->user();
        $anggota = $user->anggotaKeluarga()
            ->orderBy('nama_lengkap')
            ->get();

        $pdf = Pdf::loadView('anggota-keluarga.pdf', [
            'user' => $user,
            'anggota' => $anggota,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-anggota-keluarga.pdf');
    }

    public function create(): View
    {
        $hubunganOptions = AnggotaKeluarga::HUBUNGAN_OPTIONS;

        return view('anggota-keluarga.create', compact('hubunganOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInput($request);

        $request->user()->anggotaKeluarga()->create($validated);

        return redirect()
            ->route('anggota-keluarga.index')
            ->with('success', 'Data anggota keluarga berhasil ditambahkan.');
    }

    public function edit(Request $request, AnggotaKeluarga $anggotaKeluarga): View
    {
        $this->authorizeOwner($request, $anggotaKeluarga);
        $hubunganOptions = AnggotaKeluarga::HUBUNGAN_OPTIONS;

        return view('anggota-keluarga.edit', compact('anggotaKeluarga', 'hubunganOptions'));
    }

    public function update(Request $request, AnggotaKeluarga $anggotaKeluarga): RedirectResponse
    {
        $this->authorizeOwner($request, $anggotaKeluarga);
        $validated = $this->validateInput($request);

        $anggotaKeluarga->update($validated);

        return redirect()
            ->route('anggota-keluarga.index')
            ->with('success', 'Data anggota keluarga berhasil diperbarui.');
    }

    public function destroy(Request $request, AnggotaKeluarga $anggotaKeluarga): RedirectResponse
    {
        $this->authorizeOwner($request, $anggotaKeluarga);
        $anggotaKeluarga->delete();

        return redirect()
            ->route('anggota-keluarga.index')
            ->with('success', 'Data anggota keluarga berhasil dihapus.');
    }

    private function authorizeOwner(Request $request, AnggotaKeluarga $anggotaKeluarga): void
    {
        if ($anggotaKeluarga->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengakses data keluarga ini.');
        }
    }

    private function validateInput(Request $request): array
    {
        return $request->validate([
            'nik' => ['required', 'digits:16'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'hubungan_keluarga' => ['required', Rule::in(AnggotaKeluarga::HUBUNGAN_OPTIONS)],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
        ], [
            'nik.digits' => 'NIK anggota keluarga harus 16 digit angka.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'hubungan_keluarga.required' => 'Hubungan keluarga wajib dipilih.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);
    }
}
