<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    // ============================================================
    // DASHBOARD OWNER
    // ============================================================

    /**
     * Tampilkan dashboard owner dengan daftar kos miliknya
     */
    public function dashboard()
    {
        $owner = Auth::user();

        $kosList = Kos::milikOwner($owner->id)
                      ->orderBy('created_at', 'desc')
                      ->get();

        $stats = [
            'total'    => $kosList->count(),
            'tersedia' => $kosList->where('status', 'tersedia')->count(),
            'penuh'    => $kosList->where('status', 'penuh')->count(),
        ];

        return view('owner.dashboard', compact('kosList', 'stats', 'owner'));
    }

    // ============================================================
    // CREATE KOS
    // ============================================================

    /**
     * Form tambah kos baru
     */
    public function create()
    {
        return view('owner.kos.create');
    }

    /**
     * Simpan kos baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kos'        => 'required|string|max:255',
            'alamat'          => 'required|string|max:500',
            'harga_per_bulan' => 'required|numeric|min:0',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:tersedia,penuh',
        ], [
            'nama_kos.required'        => 'Nama kos wajib diisi.',
            'alamat.required'          => 'Alamat wajib diisi.',
            'harga_per_bulan.required' => 'Harga wajib diisi.',
            'harga_per_bulan.numeric'  => 'Harga harus berupa angka.',
            'harga_per_bulan.min'      => 'Harga tidak boleh negatif.',
            'status.required'          => 'Status wajib dipilih.',
            'status.in'                => 'Status tidak valid.',
        ]);

        Kos::create([
            'user_id'         => Auth::id(),
            'nama_kos'        => $request->nama_kos,
            'alamat'          => $request->alamat,
            'harga_per_bulan' => $request->harga_per_bulan,
            'deskripsi'       => $request->deskripsi,
            'status'          => $request->status,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Kos "' . $request->nama_kos . '" berhasil ditambahkan!');
    }

    // ============================================================
    // READ / DETAIL KOS
    // ============================================================

    /**
     * Tampilkan detail satu kos
     */
    public function show(Kos $kos)
    {
        $this->authorizeKos($kos);

        return view('owner.kos.show', compact('kos'));
    }

    // ============================================================
    // UPDATE KOS
    // ============================================================

    /**
     * Form edit kos
     */
    public function edit(Kos $kos)
    {
        $this->authorizeKos($kos);

        return view('owner.kos.edit', compact('kos'));
    }

    /**
     * Update data kos di database
     */
    public function update(Request $request, Kos $kos)
    {
        $this->authorizeKos($kos);

        $request->validate([
            'nama_kos'        => 'required|string|max:255',
            'alamat'          => 'required|string|max:500',
            'harga_per_bulan' => 'required|numeric|min:0',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:tersedia,penuh',
        ]);

        $kos->update([
            'nama_kos'        => $request->nama_kos,
            'alamat'          => $request->alamat,
            'harga_per_bulan' => $request->harga_per_bulan,
            'deskripsi'       => $request->deskripsi,
            'status'          => $request->status,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Kos "' . $kos->nama_kos . '" berhasil diperbarui!');
    }

    // ============================================================
    // DELETE KOS
    // ============================================================

    /**
     * Hapus kos dari database
     */
    public function destroy(Kos $kos)
    {
        $this->authorizeKos($kos);

        $namaKos = $kos->nama_kos;
        $kos->delete();

        return redirect()->route('owner.dashboard')
            ->with('success', 'Kos "' . $namaKos . '" berhasil dihapus.');
    }

    // ============================================================
    // PRIVATE HELPER
    // ============================================================

    /**
     * Pastikan kos yang diakses milik owner yang sedang login
     */
    private function authorizeKos(Kos $kos): void
    {
        if ($kos->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kos ini.');
        }
    }
}
