<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'total_kos'       => Kos::count(),
            'total_owner'     => User::where('role', 'owner')->count(),
            'total_penyewa'   => User::where('role', 'penyewa')->count(),
            'total_kategori'  => Kategori::count(),
            'total_fasilitas' => Fasilitas::where('is_custom', 0)->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    // ════════════════════════════════════════════════════════
    // CRUD KATEGORI
    // ════════════════════════════════════════════════════════

    public function kategoriIndex()
    {
        // Ambil semua kategori + hitung berapa kos yang pakai
        $kategoriList = Kategori::withCount('kos')
                                ->orderBy('nama')
                                ->get();
        return view('admin.kategori.index', compact('kategoriList'));
    }

    public function kategoriCreate()
    {
        return view('admin.kategori.create');
    }

    public function kategoriStore(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100|unique:kategori,nama',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        Kategori::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $request->nama . '" berhasil ditambahkan.');
    }

    public function kategoriEdit(int $id)
    {
        // Cari manual pakai find() — tidak pakai route model binding
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function kategoriUpdate(Request $request, int $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|max:100|unique:kategori,nama,' . $id,
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $kategori->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function kategoriDestroy(int $id)
    {
        $kategori   = Kategori::findOrFail($id);
        $jumlahKos  = $kategori->kos()->count();

        if ($jumlahKos > 0) {
            return back()->with('error',
                'Kategori "' . $kategori->nama . '" masih dipakai ' . $jumlahKos . ' kos.'
            );
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $nama . '" berhasil dihapus.');
    }

    // ════════════════════════════════════════════════════════
    // CRUD FASILITAS
    // ════════════════════════════════════════════════════════

    public function fasilitasIndex()
    {
        $fasilitasList = Fasilitas::where('is_custom', 0)
                                  ->orderBy('nama')
                                  ->get();
        return view('admin.fasilitas.index', compact('fasilitasList'));
    }

    public function fasilitasCreate()
    {
        return view('admin.fasilitas.create');
    }

    public function fasilitasStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150|unique:fasilitas,nama',
            'icon' => 'nullable|string|max:100',
        ], [
            'nama.unique' => 'Nama fasilitas sudah ada.',
        ]);

        Fasilitas::create([
            'nama'       => $request->nama,
            'icon'       => $request->icon ?: 'bi-check-circle',
            'is_custom'  => 0,
            'created_by' => null,
        ]);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas "' . $request->nama . '" berhasil ditambahkan.');
    }

    public function fasilitasEdit(int $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if ($fasilitas->is_custom) {
            return back()->with('error', 'Fasilitas custom owner tidak bisa diedit admin.');
        }

        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    public function fasilitasUpdate(Request $request, int $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if ($fasilitas->is_custom) abort(403);

        $request->validate([
            'nama' => 'required|string|max:150|unique:fasilitas,nama,' . $id,
            'icon' => 'nullable|string|max:100',
        ]);

        $fasilitas->update([
            'nama' => $request->nama,
            'icon' => $request->icon ?: 'bi-check-circle',
        ]);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function fasilitasDestroy(int $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if ($fasilitas->is_custom) abort(403);

        $nama = $fasilitas->nama;
        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas "' . $nama . '" berhasil dihapus.');
    }
}
