<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Kos;
use App\Models\KosFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $owner   = Auth::user();
        $kosList = Kos::milikOwner($owner->id)
                      ->with(['kategori', 'kamar', 'fotos'])
                      ->orderByDesc('created_at')
                      ->get();

        $stats = [
            'total_kos'      => $kosList->count(),
            'total_kamar'    => $kosList->sum(fn($k) => $k->kamar->count()),
            'kamar_tersedia' => $kosList->sum(fn($k) => $k->kamar->where('status', 'tersedia')->count()),
            'kamar_penuh'    => $kosList->sum(fn($k) => $k->kamar->where('status', 'penuh')->count()),
        ];

        return view('owner.dashboard', compact('kosList', 'stats', 'owner'));
    }

    // ════════════════════════════════════════════════════════
    // CRUD KOS
    // ════════════════════════════════════════════════════════

    public function kosCreate()
    {
        $kategoriList = Kategori::orderBy('nama')->get();
        return view('owner.kos.create', compact('kategoriList'));
    }

    public function kosStore(Request $request)
    {
        $request->validate([
            'nama_kos'    => 'required|string|max:255',
            'alamat'      => 'required|string|max:500',
            'kategori_id' => 'nullable|integer',
            'deskripsi'   => 'nullable|string',
            'fotos.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $kos = Kos::create([
            'user_id'     => Auth::id(),
            'kategori_id' => $request->kategori_id ?: null,
            'nama_kos'    => $request->nama_kos,
            'alamat'      => $request->alamat,
            'deskripsi'   => $request->deskripsi,
        ]);

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $i => $file) {
                $path = $file->store('kos_foto', 'public');
                KosFoto::create(['kos_id' => $kos->id, 'path' => $path, 'urutan' => $i]);
            }
        }

        // Setelah simpan kos, wajib tambah minimal 1 kamar
        return redirect()->route('owner.kos.kamar.create', $kos->id)
            ->with('success', 'Kos berhasil disimpan! Sekarang tambahkan minimal 1 kamar.');
    }

    public function kosEdit(int $id)
    {
        $kos = Kos::with('fotos')->findOrFail($id);
        $this->cekMilikOwner($kos);
        $kategoriList = Kategori::orderBy('nama')->get();
        return view('owner.kos.edit', compact('kos', 'kategoriList'));
    }

    public function kosUpdate(Request $request, int $id)
    {
        $kos = Kos::with('fotos')->findOrFail($id);
        $this->cekMilikOwner($kos);

        $request->validate([
            'nama_kos'     => 'required|string|max:255',
            'alamat'       => 'required|string|max:500',
            'kategori_id'  => 'nullable|integer',
            'deskripsi'    => 'nullable|string',
            'fotos.*'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto'   => 'nullable|array',
            'hapus_foto.*' => 'nullable|integer',
        ]);

        $kos->update([
            'kategori_id' => $request->kategori_id ?: null,
            'nama_kos'    => $request->nama_kos,
            'alamat'      => $request->alamat,
            'deskripsi'   => $request->deskripsi,
        ]);

        if ($request->filled('hapus_foto')) {
            $fotosHapus = KosFoto::whereIn('id', $request->hapus_foto)
                                 ->where('kos_id', $kos->id)
                                 ->get();
            foreach ($fotosHapus as $foto) {
                Storage::disk('public')->delete($foto->path);
                $foto->delete();
            }
        }

        if ($request->hasFile('fotos')) {
            $urutan = (int) KosFoto::where('kos_id', $kos->id)->max('urutan') + 1;
            foreach ($request->file('fotos') as $i => $file) {
                $path = $file->store('kos_foto', 'public');
                KosFoto::create(['kos_id' => $kos->id, 'path' => $path, 'urutan' => $urutan + $i]);
            }
        }

        return redirect()->route('owner.dashboard')
            ->with('success', 'Kos "' . $kos->nama_kos . '" berhasil diperbarui.');
    }

    public function kosDestroy(int $id)
    {
        $kos = Kos::with('fotos')->findOrFail($id);
        $this->cekMilikOwner($kos);

        foreach ($kos->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        $nama = $kos->nama_kos;
        $kos->delete();

        return redirect()->route('owner.dashboard')
            ->with('success', 'Kos "' . $nama . '" berhasil dihapus.');
    }

    // ════════════════════════════════════════════════════════
    // CRUD KAMAR
    // ════════════════════════════════════════════════════════

    public function kamarIndex(int $kosId)
    {
        $kos       = Kos::findOrFail($kosId);
        $this->cekMilikOwner($kos);
        $kamarList = Kamar::with('fasilitas')->where('kos_id', $kosId)->get();
        return view('owner.kamar.index', compact('kos', 'kamarList'));
    }

    public function kamarCreate(int $kosId)
    {
        $kos           = Kos::findOrFail($kosId);
        $this->cekMilikOwner($kos);
        $fasilitasList = Fasilitas::untukOwner(Auth::id())->orderBy('nama')->get();
        return view('owner.kamar.create', compact('kos', 'fasilitasList'));
    }

    public function kamarStore(Request $request, int $kosId)
    {
        $kos = Kos::findOrFail($kosId);
        $this->cekMilikOwner($kos);

        $request->validate([
            'nama_kamar'       => 'required|string|max:100',
            'harga_per_bulan'  => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:1',
            'status'           => 'required|in:tersedia,penuh',
            'deskripsi'        => 'nullable|string|max:500',
            'fasilitas_ids'    => 'nullable|array',
            'fasilitas_ids.*'  => 'integer',
            'fasilitas_custom' => 'nullable|string|max:500',
        ]);

        $kamar = Kamar::create([
            'kos_id'          => $kosId,
            'nama_kamar'      => $request->nama_kamar,
            'harga_per_bulan' => $request->harga_per_bulan,
            'stok'            => $request->stok,
            'status'          => $request->status,
            'deskripsi'       => $request->deskripsi,
        ]);

        $fasIds = $request->fasilitas_ids ?? [];

        if ($request->filled('fasilitas_custom')) {
            foreach (array_map('trim', explode(',', $request->fasilitas_custom)) as $nama) {
                if (empty($nama)) continue;
                $fas = Fasilitas::firstOrCreate(
                    ['nama' => $nama, 'created_by' => Auth::id()],
                    ['icon' => 'bi-star', 'is_custom' => 1, 'created_by' => Auth::id()]
                );
                $fasIds[] = $fas->id;
            }
        }

        // Gunakan DB::table langsung agar aman di Oracle
        foreach (array_unique($fasIds) as $fasId) {
            DB::table('kamar_fasilitas')->insert([
                'kamar_id'     => $kamar->id,
                'fasilitas_id' => (int) $fasId,
                'created_at'   => now(),
            ]);
        }

        // Cek apakah ini kamar pertama → redirect ke dashboard
        $jumlahKamar = Kamar::where('kos_id', $kosId)->count();

        if ($jumlahKamar === 1) {
            return redirect()->route('owner.kos.kamar.index', $kosId)
                ->with('success', 'Kamar pertama berhasil ditambahkan! Kos Anda sudah aktif.');
        }

        return redirect()->route('owner.kos.kamar.index', $kosId)
            ->with('success', 'Kamar "' . $kamar->nama_kamar . '" berhasil ditambahkan.');
    }

    public function kamarEdit(int $kosId, int $kamarId)
    {
        $kos               = Kos::findOrFail($kosId);
        $this->cekMilikOwner($kos);
        $kamar             = Kamar::where('kos_id', $kosId)->findOrFail($kamarId);
        $fasilitasList     = Fasilitas::untukOwner(Auth::id())->orderBy('nama')->get();
        $fasilitasTerpilih = DB::table('kamar_fasilitas')
                               ->where('kamar_id', $kamarId)
                               ->pluck('fasilitas_id')
                               ->toArray();
        return view('owner.kamar.edit', compact('kos', 'kamar', 'fasilitasList', 'fasilitasTerpilih'));
    }

    public function kamarUpdate(Request $request, int $kosId, int $kamarId)
    {
        $kos   = Kos::findOrFail($kosId);
        $this->cekMilikOwner($kos);
        $kamar = Kamar::where('kos_id', $kosId)->findOrFail($kamarId);

        $request->validate([
            'nama_kamar'       => 'required|string|max:100',
            'harga_per_bulan'  => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:1',
            'status'           => 'required|in:tersedia,penuh',
            'deskripsi'        => 'nullable|string|max:500',
            'fasilitas_ids'    => 'nullable|array',
            'fasilitas_ids.*'  => 'integer',
            'fasilitas_custom' => 'nullable|string|max:500',
        ]);

        $kamar->update([
            'nama_kamar'      => $request->nama_kamar,
            'harga_per_bulan' => $request->harga_per_bulan,
            'stok'            => $request->stok,
            'status'          => $request->status,
            'deskripsi'       => $request->deskripsi,
        ]);

        $fasIds = $request->fasilitas_ids ?? [];

        if ($request->filled('fasilitas_custom')) {
            foreach (array_map('trim', explode(',', $request->fasilitas_custom)) as $nama) {
                if (empty($nama)) continue;
                $fas = Fasilitas::firstOrCreate(
                    ['nama' => $nama, 'created_by' => Auth::id()],
                    ['icon' => 'bi-star', 'is_custom' => 1, 'created_by' => Auth::id()]
                );
                $fasIds[] = $fas->id;
            }
        }

        // Hapus pivot lama lalu isi ulang
        DB::table('kamar_fasilitas')->where('kamar_id', $kamarId)->delete();
        foreach (array_unique($fasIds) as $fasId) {
            DB::table('kamar_fasilitas')->insert([
                'kamar_id'     => $kamarId,
                'fasilitas_id' => (int) $fasId,
                'created_at'   => now(),
            ]);
        }

        return redirect()->route('owner.kos.kamar.index', $kosId)
            ->with('success', 'Kamar berhasil diperbarui.');
    }

    public function kamarDestroy(int $kosId, int $kamarId)
    {
        $kos   = Kos::findOrFail($kosId);
        $this->cekMilikOwner($kos);
        $kamar = Kamar::where('kos_id', $kosId)->findOrFail($kamarId);

        // Cegah hapus jika hanya tersisa 1 kamar
        $jumlahKamar = Kamar::where('kos_id', $kosId)->count();
        if ($jumlahKamar <= 1) {
            return back()->with('error',
                'Tidak bisa menghapus kamar terakhir. Kos harus punya minimal 1 kamar.'
            );
        }

        DB::table('kamar_fasilitas')->where('kamar_id', $kamarId)->delete();
        $nama = $kamar->nama_kamar;
        $kamar->delete();

        return redirect()->route('owner.kos.kamar.index', $kosId)
            ->with('success', 'Kamar "' . $nama . '" berhasil dihapus.');
    }

    // ── Helper ────────────────────────────────────────────────
    private function cekMilikOwner(Kos $kos): void
    {
        if ((int) $kos->user_id !== (int) Auth::id()) {
            abort(403, 'Bukan kos milik Anda.');
        }
    }
}
