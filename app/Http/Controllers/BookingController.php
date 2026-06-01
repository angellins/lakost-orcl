<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // ============================================================
    // PENYEWA — Form booking sebelum bayar
    // ============================================================

    /**
     * GET /penyewa/booking/{kamarId}
     * Tampilkan form konfirmasi booking untuk kamar tertentu.
     */
    public function form(int $kamarId)
    {
        $kamar = Kamar::with(['kos.owner', 'kos.fotos', 'fasilitas'])
                      ->findOrFail($kamarId);

        if ($kamar->status !== 'tersedia') {
            return redirect()->route('penyewa.dashboard')
                ->with('error', 'Kamar ini sudah tidak tersedia.');
        }

        // Cek apakah penyewa sudah punya booking aktif di kamar ini
        $bookingAktif = Booking::where('penyewa_id', Auth::id())
                               ->where('kamar_id', $kamarId)
                               ->whereIn('status', [
                                   Booking::STATUS_PENDING,
                                   Booking::STATUS_WAITING_PAYMENT,
                                   Booking::STATUS_PAID,
                                   Booking::STATUS_VERIFIED,
                                   Booking::STATUS_ACTIVE,
                               ])
                               ->first();

        if ($bookingAktif) {
            return redirect()->route('penyewa.booking.detail', $bookingAktif->id)
                ->with('error', 'Anda sudah memiliki booking aktif untuk kamar ini.');
        }

        return view('penyewa.booking', compact('kamar'));
    }

    /**
     * POST /penyewa/booking/{kamarId}
     * Buat data booking baru dengan status PENDING.
     * Ini adalah langkah 1 alur rekening bersama.
     */
    public function store(Request $request, int $kamarId)
    {
        $request->validate([
            'tanggal_mulai'  => 'required|date|after_or_equal:today',
            'durasi_bulan'   => 'required|integer|min:1|max:24',
            'pesan_penyewa'  => 'nullable|string|max:500',
        ]);

        $kamar = Kamar::with('kos')->findOrFail($kamarId);

        if ($kamar->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kamar sudah tidak tersedia.');
        }

        // Hitung tanggal selesai dan total harga
        $tanggalMulai   = \Carbon\Carbon::parse($request->tanggal_mulai);
        $durasibulan    = (int) $request->durasi_bulan;
        $tanggalSelesai = $tanggalMulai->copy()->addMonths($durasibulan);
        $totalHarga     = (float) $kamar->harga_per_bulan * $durasibulan;

        DB::beginTransaction();
        try {
            // Buat record booking
            $booking = Booking::create([
                'penyewa_id'      => Auth::id(),
                'kamar_id'        => $kamar->id,
                'kos_id'          => $kamar->kos_id,
                'owner_id'        => $kamar->kos->user_id,
                'tanggal_mulai'   => $tanggalMulai->toDateString(),
                'tanggal_selesai' => $tanggalSelesai->toDateString(),
                'durasi_bulan'    => $durasibulan,
                'harga_per_bulan' => $kamar->harga_per_bulan,
                'total_harga'     => $totalHarga,
                'status'          => Booking::STATUS_PENDING,
                'pesan_penyewa'   => $request->pesan_penyewa,
            ]);

            // Buat record payment kosong — menunggu penyewa upload bukti
            Payment::create([
                'booking_id'  => $booking->id,
                'penyewa_id'  => Auth::id(),
                'jumlah'      => $totalHarga,
                'status'      => Payment::STATUS_PENDING,
            ]);

            // Update status booking → menunggu pembayaran
            $booking->update(['status' => Booking::STATUS_WAITING_PAYMENT]);

            DB::commit();

            return redirect()->route('penyewa.payment.form', $booking->id)
                ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat booking: ' . $e->getMessage());
        }
    }

    /**
     * GET /penyewa/booking/{id}/detail
     * Detail booking milik penyewa.
     */
    public function detail(int $id)
    {
        $booking = Booking::with(['kamar.fasilitas', 'kos.fotos', 'owner', 'payment'])
                          ->where('penyewa_id', Auth::id())
                          ->findOrFail($id);

        return view('penyewa.booking-detail', compact('booking'));
    }

    /**
     * GET /penyewa/bookings
     * Riwayat semua booking milik penyewa.
     */
    public function index()
    {
        $bookings = Booking::with(['kamar', 'kos', 'payment'])
                           ->where('penyewa_id', Auth::id())
                           ->orderByDesc('created_at')
                           ->get();

        return view('penyewa.booking-index', compact('bookings'));
    }

    /**
     * POST /penyewa/booking/{id}/cancel
     * Penyewa batalkan booking yang masih PENDING atau WAITING_PAYMENT.
     */
    public function cancel(int $id)
    {
        $booking = Booking::where('penyewa_id', Auth::id())->findOrFail($id);

        $bisaDibatalkan = in_array($booking->status, [
            Booking::STATUS_PENDING,
            Booking::STATUS_WAITING_PAYMENT,
        ]);

        if (! $bisaDibatalkan) {
            return back()->with('error', 'Booking tidak dapat dibatalkan pada status ini.');
        }

        $booking->update(['status' => Booking::STATUS_CANCELLED]);

        return redirect()->route('penyewa.booking.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    // ============================================================
    // OWNER — Lihat booking yang masuk ke kosnya
    // ============================================================

    /**
     * GET /owner/bookings
     */
    public function indexOwner()
    {
        $bookings = Booking::with(['kamar', 'kos', 'penyewa', 'payment'])
                           ->where('owner_id', Auth::id())
                           ->orderByDesc('created_at')
                           ->get();

        return view('owner.booking-index', compact('bookings'));
    }

    /**
     * GET /owner/bookings/{id}
     */
    public function detailOwner(int $id)
    {
        $booking = Booking::with(['kamar.fasilitas', 'kos', 'penyewa', 'payment'])
                          ->where('owner_id', Auth::id())
                          ->findOrFail($id);

        return view('owner.booking-detail', compact('booking'));
    }

    // ============================================================
    // ADMIN — Lihat semua booking di seluruh platform
    // ============================================================

    /**
     * GET /admin/bookings
     */
    public function indexAdmin()
    {
        $bookings = Booking::with(['kamar', 'kos', 'penyewa', 'owner', 'payment'])
                           ->orderByDesc('created_at')
                           ->get();

        return view('admin.booking-index', compact('bookings'));
    }

    /**
     * GET /admin/bookings/{id}
     */
    public function detailAdmin(int $id)
    {
        $booking = Booking::with(['kamar.fasilitas', 'kos', 'penyewa', 'owner', 'payment'])
                          ->findOrFail($id);

        return view('admin.booking-detail', compact('booking'));
    }
}
