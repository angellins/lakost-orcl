<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendala;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class KendalaController extends Controller
{
    // Halaman List & Form Lapor Kendala
    public function index()
    {
        $userId = Auth::id();

        // SINKRONISASI ORACLE: Gunakan 'penyewa_id' sesuai isi skema tabel BOOKINGS
        // dan gunakan status uppercase 'ACTIVE' atau 'VERIFIED' sesuai check constraint
        $bookingAktif = Booking::where('penyewa_id', $userId)
                                ->whereIn('status', ['ACTIVE', 'VERIFIED'])
                                ->with(['kos', 'kamar'])
                                ->first();

        // Proteksi: Jika dia orang luar (tidak punya bookingan aktif), lempar balik
        if (!$bookingAktif) {
            return redirect()->route('penyewa.dashboard')
                             ->with('error', 'Akses ditolak. Anda harus aktif menempati kamar kos untuk melaporkan kendala.');
        }

        // Ambil riwayat komplain penyewa
        $riwayatKendala = Kendala::where('user_id', $userId)->latest()->get();

        // Path view mengarah ke file kendala-index.blade.php kamu
        return view('penyewa.kendala-index', compact('bookingAktif', 'riwayatKendala'));
    }

    // Proses Simpan Laporan
    public function store(Request $request)
    {
        $request->validate([
            'judul_kendala'     => 'required|string|max:255',
            'deskripsi_kendala' => 'required|string',
            'kos_id'            => 'required|integer',
            'kamar_id'          => 'required|integer',
        ]);

        Kendala::create([
            'kos_id'            => $request->kos_id,
            'kamar_id'          => $request->kamar_id,
            'user_id'           => Auth::id(),
            'judul_kendala'     => $request->judul_kendala,
            'deskripsi_kendala' => $request->deskripsi_kendala,
            'status'            => 'pending'
        ]);

        return redirect()->back()->with('success', 'Laporan kendala berhasil dikirim ke Owner.');
    }
}
