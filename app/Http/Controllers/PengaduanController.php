<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\PengaduanTimeline;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $pengaduan = $this->filteredQuery($request)->latest()->paginate(10)->withQueryString();
        $statusLabels = Pengaduan::STATUS_LABELS;

        return view('pengaduan.index', compact('pengaduan', 'statusLabels'));
    }

    public function exportPdf(Request $request): Response
    {
        $user = $request->user();
        $pengaduan = $this->filteredQuery($request)->latest()->get();

        $pdf = Pdf::loadView('pengaduan.pdf', [
            'pengaduan' => $pengaduan,
            'user' => $user,
            'filterStatus' => $request->string('status')->toString(),
            'filterSearch' => $request->string('search')->toString(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-pengaduan-rt009.pdf');
    }

    private function filteredQuery(Request $request): Builder
    {
        $user = $request->user();
        $query = Pengaduan::with('pelapor');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('kode_tiket', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%")
                    ->orWhere('lokasi_kejadian', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function create(): View
    {
        $kategoriOptions = Pengaduan::KATEGORI_OPTIONS;

        return view('pengaduan.create', compact('kategoriOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:5', 'max:150'],
            'kategori' => ['required', Rule::in(Pengaduan::KATEGORI_OPTIONS)],
            'lokasi_kejadian' => ['required', 'string', 'max:150'],
            'isi_laporan' => ['required', 'string', 'min:10'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul.min' => 'Judul pengaduan minimal 5 karakter.',
            'isi_laporan.min' => 'Isi laporan minimal 10 karakter agar pengurus RT mudah memahami.',
            'foto_bukti.image' => 'File bukti harus berupa gambar (JPG/PNG/WebP).',
            'foto_bukti.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('pengaduan', 'public');
        }

        $pengaduan = Pengaduan::create([
            'user_id' => $request->user()->id,
            'kode_tiket' => Pengaduan::generateKodeTiket(),
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'lokasi_kejadian' => $validated['lokasi_kejadian'],
            'isi_laporan' => $validated['isi_laporan'],
            'foto_bukti' => $fotoPath,
            'status' => Pengaduan::STATUS_DIAJUKAN,
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => $request->user()->id,
            'status' => Pengaduan::STATUS_DIAJUKAN,
            'catatan' => 'Laporan pengaduan dikirim oleh warga.',
        ]);

        return redirect()
            ->route('pengaduan.show', $pengaduan)
            ->with('success', 'Pengaduan berhasil dikirim dengan nomor tiket ' . $pengaduan->kode_tiket . '.');
    }

    public function show(Request $request, Pengaduan $pengaduan): View
    {
        $this->authorizeView($request, $pengaduan);
        $pengaduan->load(['pelapor', 'timelines.aktor']);
        $statusLabels = Pengaduan::STATUS_LABELS;

        return view('pengaduan.show', compact('pengaduan', 'statusLabels'));
    }

    public function edit(Request $request, Pengaduan $pengaduan): View
    {
        $this->authorizeEdit($request, $pengaduan);
        $kategoriOptions = Pengaduan::KATEGORI_OPTIONS;

        return view('pengaduan.edit', compact('pengaduan', 'kategoriOptions'));
    }

    public function update(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorizeEdit($request, $pengaduan);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:5', 'max:150'],
            'kategori' => ['required', Rule::in(Pengaduan::KATEGORI_OPTIONS)],
            'lokasi_kejadian' => ['required', 'string', 'max:150'],
            'isi_laporan' => ['required', 'string', 'min:10'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto_bukti')) {
            if ($pengaduan->foto_bukti) {
                Storage::disk('public')->delete($pengaduan->foto_bukti);
            }
            $validated['foto_bukti'] = $request->file('foto_bukti')->store('pengaduan', 'public');
        }

        $pengaduan->update($validated);

        return redirect()
            ->route('pengaduan.show', $pengaduan)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        if (! $request->user()->isAdmin()) {
            $this->authorizeEdit($request, $pengaduan);
        }

        if ($pengaduan->foto_bukti) {
            Storage::disk('public')->delete($pengaduan->foto_bukti);
        }

        $pengaduan->delete();

        return redirect()
            ->route('pengaduan.index')
            ->with('success', $request->user()->isAdmin()
                ? 'Pengaduan berhasil dihapus.'
                : 'Pengaduan berhasil dibatalkan dan dihapus.');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pengaduan::STATUS_LABELS))],
            'catatan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan.required' => 'Catatan tindak lanjut wajib diisi agar warga mengetahui progresnya.',
            'catatan.min' => 'Catatan minimal 5 karakter.',
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => $request->user()->id,
            'status' => $validated['status'],
            'catatan' => $validated['catatan'],
        ]);

        return redirect()
            ->route('pengaduan.show', $pengaduan)
            ->with('success', 'Status & timeline pengaduan berhasil diperbarui.');
    }

    private function authorizeView(Request $request, Pengaduan $pengaduan): void
    {
        $user = $request->user();
        if (! $user->isAdmin() && $pengaduan->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak melihat pengaduan warga lain.');
        }
    }

    private function authorizeEdit(Request $request, Pengaduan $pengaduan): void
    {
        $user = $request->user();
        if ($pengaduan->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah pengaduan ini.');
        }
    }
}
