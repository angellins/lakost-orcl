<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // ============================================================
    // PENYEWA — Upload bukti transfer
    // ============================================================

    /**
     * GET /penyewa/payment/{bookingId}
     * Form upload bukti transfer.
     */
    public function form(int $bookingId)
    {
        $booking = Booking::with(['kamar', 'kos', 'payment'])
                          ->where('penyewa_id', Auth::id())
                          ->findOrFail($bookingId);

        // Hanya booking WAITING_PAYMENT yang bisa upload bukti
        if (! in_array($booking->status, [
            Booking::STATUS_WAITING_PAYMENT,
            Booking::STATUS_PAID, // boleh upload ulang jika rejected
        ])) {
            return redirect()->route('penyewa.booking.detail', $bookingId)
                ->with('error', 'Tidak perlu upload bukti untuk status booking ini.');
        }

        $payment = $booking->payment;

        return view('penyewa.payment-form', compact('booking', 'payment'));
    }

    /**
     * POST /penyewa/payment/{bookingId}
     * Penyewa upload bukti transfer → status jadi UPLOADED (menunggu admin).
     */
    public function upload(Request $request, int $bookingId)
    {
        $request->validate([
            'bukti_transfer'           => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'metode_pembayaran'        => 'required|string|max:50',
            'bank_pengirim'            => 'required|string|max:100',
            'nama_pengirim'            => 'required|string|max:150',
            'nomor_rekening_pengirim'  => 'required|string|max:50',
            'tanggal_bayar'            => 'required|date',
        ], [
            'bukti_transfer.required' => 'Bukti transfer wajib diupload.',
            'bukti_transfer.max'      => 'Ukuran file maksimal 3MB.',
        ]);

        $booking = Booking::with('payment')
                          ->where('penyewa_id', Auth::id())
                          ->findOrFail($bookingId);

        if (! in_array($booking->status, [
            Booking::STATUS_WAITING_PAYMENT,
            Booking::STATUS_PAID,
        ])) {
            return back()->with('error', 'Status booking tidak memungkinkan upload bukti.');
        }

        DB::beginTransaction();
        try {
            // Simpan file bukti transfer
            $path = $request->file('bukti_transfer')
                            ->store('bukti_transfer', 'public');

            $payment = $booking->payment;

            // Hapus file lama jika ada (upload ulang)
            if ($payment->bukti_transfer) {
                Storage::disk('public')->delete($payment->bukti_transfer);
            }

            // Update data payment
            $payment->update([
                'bukti_transfer'           => $path,
                'metode_pembayaran'        => $request->metode_pembayaran,
                'bank_pengirim'            => $request->bank_pengirim,
                'nama_pengirim'            => $request->nama_pengirim,
                'nomor_rekening_pengirim'  => $request->nomor_rekening_pengirim,
                'tanggal_bayar'            => $request->tanggal_bayar,
                'status'                   => Payment::STATUS_UPLOADED,
                // Reset catatan jika upload ulang setelah reject
                'catatan_verifikasi'       => null,
                'verified_by'              => null,
                'verified_at'              => null,
            ]);

            // Update status booking
            $booking->update(['status' => Booking::STATUS_PAID]);

            DB::commit();

            return redirect()->route('penyewa.payment.status', $bookingId)
                ->with('success', 'Bukti transfer berhasil dikirim! Menunggu verifikasi admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal upload bukti: ' . $e->getMessage());
        }
    }

    /**
     * GET /penyewa/payment/{bookingId}/status
     * Halaman status pembayaran penyewa.
     */
    public function status(int $bookingId)
    {
        $booking = Booking::with(['kamar', 'kos', 'payment'])
                          ->where('penyewa_id', Auth::id())
                          ->findOrFail($bookingId);

        return view('penyewa.payment-status', compact('booking'));
    }

    // ============================================================
    // ADMIN — Verifikasi & Tolak Pembayaran
    // ============================================================

    /**
     * GET /admin/payments
     * Daftar semua pembayaran, prioritaskan yang UPLOADED.
     */
    public function indexAdmin()
    {
        $payments = Payment::with(['booking.kos', 'booking.kamar', 'penyewa'])
                           ->orderByRaw("CASE WHEN status = 'UPLOADED' THEN 0 ELSE 1 END")
                           ->orderByDesc('created_at')
                           ->get();

        return view('admin.payment-index', compact('payments'));
    }

    /**
     * GET /admin/payments/{id}
     * Detail satu pembayaran untuk dicek admin.
     */
    public function detailAdmin(int $id)
    {
        $payment = Payment::with([
                        'booking.kamar.fasilitas',
                        'booking.kos',
                        'booking.penyewa',
                        'booking.owner.wallet',
                    ])
                    ->findOrFail($id);

        return view('admin.payment-detail', compact('payment'));
    }

    /**
     * POST /admin/payments/{id}/verify
     *
     * INTI SISTEM REKENING BERSAMA:
     * Admin verifikasi bukti transfer valid.
     * Dalam satu transaksi atomik:
     *   1. Lock payment row agar tidak ada race condition
     *   2. Ubah status payment → VERIFIED
     *   3. Ubah status booking → ACTIVE
     *   4. Kurangi stok kamar (status kamar → penuh jika stok habis)
     *   5. Tambah saldo wallet owner
     *   6. Catat mutasi di wallet_transactions
     *
     * Menggunakan DB::beginTransaction() + lockForUpdate() untuk Oracle.
     */
    public function verify(Request $request, int $id)
    {
        $request->validate([
            'catatan_verifikasi' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // ── LANGKAH 1: Lock row payment ───────────────────
            // lockForUpdate() → SELECT ... FOR UPDATE di Oracle
            // Mencegah admin lain memverifikasi payment yang sama secara bersamaan
            $payment = Payment::lockForUpdate()->findOrFail($id);

            // Validasi: hanya status UPLOADED yang bisa diverifikasi
            if ($payment->status !== Payment::STATUS_UPLOADED) {
                DB::rollBack();
                return back()->with('error',
                    'Pembayaran ini sudah diproses sebelumnya (status: ' . $payment->status . ').'
                );
            }

            // ── LANGKAH 2: Lock booking row ───────────────────
            $booking = Booking::lockForUpdate()->findOrFail($payment->booking_id);

            if ($booking->status !== Booking::STATUS_PAID) {
                DB::rollBack();
                return back()->with('error', 'Status booking tidak valid untuk diverifikasi.');
            }

            // ── LANGKAH 3: Lock kamar row ─────────────────────
            $kamar = Kamar::lockForUpdate()->findOrFail($booking->kamar_id);

            // ── LANGKAH 4: Update payment → VERIFIED ──────────
            $payment->update([
                'status'              => Payment::STATUS_VERIFIED,
                'catatan_verifikasi'  => $request->catatan_verifikasi,
                'verified_by'         => Auth::id(),
                'verified_at'         => now(),
            ]);

            // ── LANGKAH 5: Update booking → ACTIVE ───────────
            $booking->update([
                'status'      => Booking::STATUS_ACTIVE,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'catatan_admin' => $request->catatan_verifikasi,
            ]);

            // ── LANGKAH 6: Kurangi stok kamar ────────────────
            $stokBaru = max(0, (int) $kamar->stok - 1);
            $kamar->update([
                'stok'   => $stokBaru,
                'status' => $stokBaru <= 0 ? 'penuh' : 'tersedia',
            ]);

            // ── LANGKAH 7: Tambah saldo wallet owner ─────────
            // Ambil atau buat wallet owner
            $owner  = $booking->owner;
            $wallet = $owner->getOrCreateWallet();

            // Lock wallet row juga agar aman dari concurrent update
            $wallet = \App\Models\OwnerWallet::lockForUpdate()->find($wallet->id);

            $keterangan = sprintf(
                'Pendapatan booking #%d - %s di %s (%d bulan)',
                $booking->id,
                $kamar->nama_kamar,
                $booking->kos->nama_kos,
                $booking->durasi_bulan
            );

            $wallet->tambahSaldo(
                jumlah      : (float) $booking->total_harga,
                keterangan  : $keterangan,
                bookingId   : $booking->id
            );

            DB::commit();

            return redirect()->route('admin.payment.index')
                ->with('success',
                    'Pembayaran #' . $id . ' berhasil diverifikasi. ' .
                    'Saldo owner ' . $owner->name . ' bertambah ' .
                    'Rp ' . number_format($booking->total_harga, 0, ',', '.') . '.'
                );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Verifikasi gagal: ' . $e->getMessage());
        }
    }

    /**
     * POST /admin/payments/{id}/reject
     * Admin tolak bukti transfer → penyewa harus upload ulang.
     */
    public function reject(Request $request, int $id)
    {
        $request->validate([
            'catatan_verifikasi' => 'required|string|max:500',
        ], [
            'catatan_verifikasi.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::beginTransaction();
        try {
            $payment = Payment::lockForUpdate()->findOrFail($id);

            if ($payment->status !== Payment::STATUS_UPLOADED) {
                DB::rollBack();
                return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
            }

            $booking = Booking::lockForUpdate()->findOrFail($payment->booking_id);

            // Update payment → REJECTED
            $payment->update([
                'status'             => Payment::STATUS_REJECTED,
                'catatan_verifikasi' => $request->catatan_verifikasi,
                'verified_by'        => Auth::id(),
                'verified_at'        => now(),
            ]);

            // Kembalikan booking → WAITING_PAYMENT agar penyewa bisa upload ulang
            $booking->update([
                'status'        => Booking::STATUS_WAITING_PAYMENT,
                'catatan_admin' => $request->catatan_verifikasi,
            ]);

            // Reset status payment ke PENDING agar bisa upload ulang
            $payment->update(['status' => Payment::STATUS_REJECTED]);

            DB::commit();

            return redirect()->route('admin.payment.index')
                ->with('success', 'Pembayaran ditolak. Penyewa akan diminta upload ulang bukti transfer.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak pembayaran: ' . $e->getMessage());
        }
    }
}
