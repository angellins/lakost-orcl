<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Kos;
use App\Models\KosFoto;
use App\Models\Booking;      // <-- FIX: Impor model secara resmi
use App\Models\OwnerWallet;  // <-- FIX: Impor model secara resmi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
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
            'kamar_tersedia' => max(0, $kosList->sum(fn($k) => $k->kamar->count()) -
                            Booking::where('owner_id', $owner->id)
                                   ->whereIn('status', ['ACTIVE', 'VERIFIED'])
                                   ->count()),
            'kamar_penuh'    => $kosList->sum(fn($k) => $k->kamar->where('status', 'penuh')->count()),
            'kamar_terisi'   => Booking::where('owner_id', $owner->id)
                                   ->whereIn('status', ['ACTIVE', 'VERIFIED'])
                                   ->count(),
        ];

        // Jumlah booking aktif per kos — untuk ditampilkan di card kos
        $bookingPerKos = Booking::where('owner_id', $owner->id)
                                ->whereIn('status', ['ACTIVE', 'VERIFIED', 'PAID'])
                                ->selectRaw('kos_id, COUNT(*) as total')
                                ->groupBy('kos_id')
                                ->pluck('total', 'kos_id')
                                ->toArray();

        // ── LOGIKA FINANSIAL REAL-TIME (SUDAH SINKRON DATA ORACLE) ──
        $wallet = \App\Models\OwnerWallet::where('owner_id', $owner->id)->first();

        // 1. Total Uang Masuk dari Payment penyewa yang terverifikasi
        $totalMasuk = \App\Models\Payment::whereHas('booking', function($q) use ($owner) {
            $q->where('owner_id', $owner->id);
        })->where('status', 'VERIFIED')->sum('jumlah');

        // 2. Total Penarikan APPROVED (Menggunakan nama kolom 'jumlah')
        $totalDitarikApproved = \App\Models\Withdrawal::where('owner_id', $owner->id)
            ->where('status', 'APPROVED')
            ->sum('jumlah');

        // 3. Total Penarikan PENDING (Menggunakan nama kolom 'jumlah')
        $totalDitarikPending = \App\Models\Withdrawal::where('owner_id', $owner->id)
            ->where('status', 'PENDING')
            ->sum('jumlah');

        // Saldo wallet riil yang belum dipotong antrean pending
        $saldoWalletSaya = $totalMasuk - $totalDitarikApproved;

        $bookingTerbaru = Booking::with(['penyewa', 'kamar'])
                                ->where('owner_id', $owner->id)
                                ->orderByDesc('created_at')
                                ->limit(5)
                                ->get();

        return view('owner.dashboard', compact(
            'kosList', 'stats', 'owner', 'wallet', 'bookingTerbaru',
            'bookingPerKos', 'saldoWalletSaya', 'totalMasuk',
            'totalDitarikApproved', 'totalDitarikPending'
        ));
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
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'fotos'       => 'nullable|array|max:10', // <-- Ditambahkan kelonggaran kuota foto semisal butuh banyak
            'fotos.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $kos = Kos::create([
            'user_id'     => Auth::id(),
            'kategori_id' => $request->kategori_id ?: null,
            'nama_kos'    => $request->nama_kos,
            'alamat'      => $request->alamat,
            'deskripsi'   => $request->deskripsi,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
        ]);

        // FIX MULTIPLE UPLOAD: Looping penyimpanan array foto kos
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $i => $file) {
                if ($file->isValid()) {
                    // Simpan file fisik ke direktori storage/app/public/kos_foto
                    $path = $file->store('kos_foto', 'public');

                    // Simpan record ke tabel KosFoto
                    KosFoto::create([
                        'kos_id' => $kos->id,
                        'path'   => $path,
                        'urutan' => $i
                    ]);
                }
            }
        }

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

        // 1. VALIDASI: Pastikan input koordinat diijinkan dan foto berbentuk array
        $request->validate([
            'nama_kos'         => 'required|string|max:255',
            'alamat'           => 'required|string|max:500',
            'kategori_id'      => 'nullable|integer',
            'deskripsi'        => 'nullable|string',
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
            'foto_kos_baru'    => 'nullable|array|max:10', // SINKRON: Mengikuti nama input di Blade baru
            'foto_kos_baru.*'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto'       => 'nullable|array',
            'hapus_foto.*'     => 'nullable|integer',
        ]);

        // 2. UPDATE UTAMA: Masukkan data teks beserta Latitude & Longitude agar STAY menetap
        $kos->update([
            'kategori_id' => $request->kategori_id ?: null,
            'nama_kos'    => $request->nama_kos,
            'alamat'      => $request->alamat,
            'deskripsi'   => $request->deskripsi,
            'latitude'    => $request->latitude,   // FIX: Menjamin koordinat tersimpan
            'longitude'   => $request->longitude,  // FIX: Menjamin koordinat tersimpan
        ]);

        // 3. LOGIKA HAPUS FOTO: Menghapus foto lama yang dicentang owner
        if ($request->filled('hapus_foto')) {
            $fotosHapus = KosFoto::whereIn('id', $request->hapus_foto)
                                 ->where('kos_id', $kos->id)
                                 ->get();
            foreach ($fotosHapus as $foto) {
                if (Storage::disk('public')->exists($foto->path)) {
                    Storage::disk('public')->delete($foto->path);
                }
                $foto->delete();
            }
        }

        // 4. FIX MULTIPLE UPLOAD: Menyimpan banyak foto baru sekaligus ke Oracle (lakost_orcl)
        if ($request->hasFile('foto_kos_baru')) {
            // Hitung nomor urutan terakhir agar tidak menimpa index foto lama yang tersisa
            $urutanTerakhir = (int) KosFoto::where('kos_id', $kos->id)->max('urutan');

            foreach ($request->file('foto_kos_baru') as $i => $file) {
                if ($file->isValid()) {
                    $path = $file->store('kos_foto', 'public');

                    KosFoto::create([
                        'kos_id' => $kos->id,
                        'path'   => $path,
                        'urutan' => ($urutanTerakhir + 1) + $i // Urutan menyambung sempurna
                    ]);
                }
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
            'foto_kamar'       => 'nullable|array|max:5', // <-- FIX: Multiple file array validation
            'foto_kamar.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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

        foreach (array_unique($fasIds) as $fasId) {
            DB::table('kamar_fasilitas')->insert([
                'kamar_id'     => $kamar->id,
                'fasilitas_id' => (int) $fasId,
                'created_at'   => now(),
            ]);
        }

        if ($request->hasFile('foto_kamar')) {
            foreach ($request->file('foto_kamar') as $i => $file) {
                $path = $file->store('kamar_foto', 'public');
                DB::table('kamar_foto')->insert([
                    'kamar_id'   => $kamar->id,
                    'path'       => $path,
                    'urutan'     => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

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

        $jumlahKamar = Kamar::where('kos_id', $kosId)->count();
        if ($jumlahKamar <= 1) {
            return back()->with('error', 'Tidak bisa menghapus kamar terakhir. Kos harus punya minimal 1 kamar.');
        }

        DB::table('kamar_fasilitas')->where('kamar_id', $kamarId)->delete();
        $nama = $kamar->nama_kamar;
        $kamar->delete();

        return redirect()->route('owner.kos.kamar.index', $kosId)
            ->with('success', 'Kamar "' . $nama . '" berhasil dihapus.');
    }

    // ── Halaman booking menunggu konfirmasi ──────────────────
    public function bookingMenunggu()
    {
        $bookings = Booking::with(['penyewa', 'kos', 'kamar', 'payment'])
                           ->where('owner_id', Auth::id())
                           ->whereIn('status', ['PAID', 'WAITING_PAYMENT'])
                           ->orderByDesc('created_at')
                           ->get();

        return view('owner.booking-menunggu', compact('bookings'));
    }

    // ── Setujui atau Tolak booking (dari halaman menunggu) ────
    public function bookingKonfirmasi(Request $request, int $id)
    {
        $request->validate([
            'aksi'    => 'required|in:setujui,tolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        $booking = Booking::where('owner_id', Auth::id())
                          ->whereIn('status', ['PAID', 'WAITING_PAYMENT'])
                          ->findOrFail($id);

        if ($request->aksi === 'setujui') {
            $booking->update([
                'status'        => Booking::STATUS_ACTIVE,
                'catatan_admin' => $request->catatan,
                'verified_at'   => now(),
                'verified_by'   => Auth::id(),
            ]);

            return redirect()->route('owner.booking.menunggu')
                ->with('success', 'Booking #' . $id . ' berhasil disetujui.');
        }

        $booking->update([
            'status'        => Booking::STATUS_REJECTED,
            'catatan_admin' => $request->catatan,
        ]);

        return redirect()->route('owner.booking.menunggu')
            ->with('success', 'Booking #' . $id . ' telah ditolak.');
    }

    // ── Batalkan booking aktif + kurangi saldo wallet owner ──
    public function bookingBatalkan(Request $request, int $id)
    {
        $request->validate([
            'alasan_batal' => 'required|string|min:10|max:500',
        ], [
            'alasan_batal.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_batal.min'      => 'Alasan minimal 10 karakter.',
        ]);

        DB::beginTransaction();
        try {
            $booking = Booking::lockForUpdate()
                              ->where('owner_id', Auth::id())
                              ->where('status', Booking::STATUS_ACTIVE)
                              ->findOrFail($id);

            $booking->update([
                'status'        => Booking::STATUS_CANCELLED,
                'catatan_admin' => 'Dibatalkan oleh owner. Alasan: ' . $request->alasan_batal,
            ]);

            $kamar = Kamar::lockForUpdate()->find($booking->kamar_id);
            if ($kamar) {
                $stokBaru = (int) $kamar->stok + 1;
                $kamar->update([
                    'stok'   => $stokBaru,
                    'status' => 'tersedia',
                ]);
            }

            $wallet = OwnerWallet::lockForUpdate()
                                 ->where('owner_id', Auth::id())
                                 ->first();

            if ($wallet && (float) $wallet->saldo >= (float) $booking->total_harga) {
                $keterangan = sprintf(
                    'Pembatalan booking #%d - %s (%s). Alasan: %s',
                    $booking->id,
                    $booking->kos->nama_kos ?? '-',
                    $booking->kamar->nama_kamar ?? '-',
                    $request->alasan_batal
                );

                $wallet->kurangiSaldo(
                    (float) $booking->total_harga,
                    $keterangan
                );
            }

            DB::commit();
            return redirect()->route('owner.booking.index')
                ->with('success', 'Booking #' . $id . ' berhasil dibatalkan. Saldo wallet disesuaikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan booking: ' . $e->getMessage());
        }
    }

    // ── Helper ────────────────────────────────────────────────
    private function cekMilikOwner(Kos $kos): void
    {
        if ((int) $kos->user_id !== (int) Auth::id()) {
            abort(403, 'Bukan kos milik Anda.');
        }
    }
}
