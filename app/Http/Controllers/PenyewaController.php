<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Kategori;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenyewaController extends Controller
{
    // ── Dashboard / Katalog ───────────────────────────────────
    public function dashboard(Request $request)
    {
        $penyewa = Auth::user();
        $query   = Kos::tersedia()->with(['kategori', 'fotos']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_kos', 'LIKE', '%' . $s . '%')
                  ->orWhere('alamat',  'LIKE', '%' . $s . '%');
            });
        }

        if ($request->filled('harga_max')) {
            $query->whereHas('kamar', function ($q) use ($request) {
                $q->where('harga_per_bulan', '<=', $request->harga_max)
                  ->where('status', 'tersedia');
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Ambil kos lalu hitung rentang harga dari DB langsung
        // agar tidak N+1 query
        $kosList = $query->orderByDesc('created_at')->get();

        // Inject rentang harga ke setiap kos
        $kosIds = $kosList->pluck('id')->toArray();

        $rentangHarga = [];
        if (!empty($kosIds)) {
            $rows = DB::table('kamar')
                      ->whereIn('kos_id', $kosIds)
                      ->where('status', 'tersedia')
                      ->select(
                          'kos_id',
                          DB::raw('MIN(harga_per_bulan) as harga_min'),
                          DB::raw('MAX(harga_per_bulan) as harga_max')
                      )
                      ->groupBy('kos_id')
                      ->get();

            foreach ($rows as $row) {
                if ($row->harga_min == $row->harga_max) {
                    $rentangHarga[$row->kos_id] = 'Rp ' . number_format($row->harga_min, 0, ',', '.');
                } else {
                    $rentangHarga[$row->kos_id] =
                        'Rp ' . number_format($row->harga_min, 0, ',', '.') .
                        ' - Rp ' . number_format($row->harga_max, 0, ',', '.');
                }
            }
        }

        $kategoriList = Kategori::orderBy('nama')->get();

        return view('penyewa.dashboard', compact('kosList', 'penyewa', 'kategoriList', 'rentangHarga'));
    }

    // ── Detail Kos ────────────────────────────────────────────
    public function showKos(int $id)
    {
        $kos = Kos::with(['kategori', 'fotos', 'owner'])
                  ->findOrFail($id);

        if (! $kos->kamar()->where('status', 'tersedia')->exists()) {
            return redirect()->route('penyewa.dashboard')
                ->with('error', 'Kos ini sudah tidak tersedia.');
        }

        $jumlahKamarTersedia = $kos->kamar()->where('status', 'tersedia')->count();

        return view('penyewa.detail', compact('kos', 'jumlahKamarTersedia'));
    }

    // ── Variasi Kamar ─────────────────────────────────────────
    /**
     * Halaman pilih variasi kamar.
     * Hanya muncul jika kos punya lebih dari 1 tipe kamar.
     * Jika hanya 1 kamar → otomatis redirect ke booking form.
     */
    public function variasiKamar(int $id)
    {
        $kos = Kos::with(['fotos'])->findOrFail($id);

        $kamarList = Kamar::with('fasilitas')
                          ->where('kos_id', $id)
                          ->where('status', 'tersedia')
                          ->get();

        if ($kamarList->isEmpty()) {
            return redirect()->route('penyewa.dashboard')
                ->with('error', 'Tidak ada kamar tersedia.');
        }

        // Hanya 1 kamar → langsung ke booking
        if ($kamarList->count() === 1) {
            return redirect()->route('penyewa.booking.form', $kamarList->first()->id);
        }

        return view('penyewa.variasi', compact('kos', 'kamarList'));
    }

    // ── Booking Form ──────────────────────────────────────────
    public function bookingForm(int $kamarId)
    {
        $kamar = Kamar::with(['kos.fotos', 'kos.owner', 'fasilitas'])->findOrFail($kamarId);

        if ($kamar->status !== 'tersedia') {
            return redirect()->route('penyewa.dashboard')
                ->with('error', 'Kamar ini sudah tidak tersedia.');
        }

        return view('penyewa.booking', compact('kamar'));
    }

    // ── Booking Store ─────────────────────────────────────────
    public function bookingStore(Request $request, int $kamarId)
    {
        $kamar = Kamar::with('kos')->findOrFail($kamarId);

        if ($kamar->status !== 'tersedia') {
            return back()->with('error', 'Kamar tidak tersedia.');
        }

        // Di sini nanti bisa disambung ke tabel booking.
        // Untuk sekarang tampilkan konfirmasi saja.
        return redirect()->route('penyewa.dashboard')
            ->with('success',
                'Permintaan booking kamar "' . $kamar->nama_kamar . '" di ' .
                $kamar->kos->nama_kos . ' berhasil dikirim! Owner akan menghubungi Anda.'
            );
    }
}
