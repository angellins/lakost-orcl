<?php

namespace App\Http\View\Composers;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Payment;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SidebarComposer
{
    /**
     * Inject $sidebarStats ke semua view yang memakai layouts.app.
     * Dipanggil otomatis oleh AppServiceProvider.
     */
    public function compose(View $view): void
    {
        if (! Auth::check()) {
            $view->with('sidebarStats', []);
            return;
        }

        $user  = Auth::user();
        $stats = [];

        // ── ADMIN ─────────────────────────────────────────────
        if ($user->role === 'admin') {
            $stats['payment_pending']    = Payment::where('status', 'UPLOADED')->count();
            $stats['withdrawal_pending'] = Withdrawal::where('status', 'PENDING')->count();
            $stats['booking_baru']       = Booking::where('status', 'PAID')->count();
            $stats['refund_pending']     = Booking::where('status', 'CANCELLED')
                                          ->whereHas('payment', fn($q) =>
                                              $q->where('status', 'VERIFIED')
                                          )
                                          ->count();
        }

        // ── OWNER ─────────────────────────────────────────────
        elseif ($user->role === 'owner') {
            $stats['kos_disewa'] = Booking::where('owner_id', $user->id)
                                          ->where('status', 'ACTIVE')
                                          ->count();

            $stats['menunggu_konfirmasi'] = Booking::where('owner_id', $user->id)
                                                   ->whereIn('status', ['PAID', 'WAITING_PAYMENT'])
                                                   ->count();

            // Jumlah kamar tersedia milik owner ini
            $stats['kamar_tersedia'] = Kamar::whereHas('kos', function ($q) use ($user) {
                                                $q->where('user_id', $user->id);
                                            })
                                            ->where('status', 'tersedia')
                                            ->count();
        }

        // ── PENYEWA ───────────────────────────────────────────
        elseif ($user->role === 'penyewa') {
            $stats['booking_aktif'] = Booking::where('penyewa_id', $user->id)
                                             ->where('status', 'ACTIVE')
                                             ->count();

            // Booking yang butuh aksi (perlu upload bukti / menunggu verifikasi)
            $stats['payment_perlu_aksi'] = Booking::where('penyewa_id', $user->id)
                                                  ->whereIn('status', ['WAITING_PAYMENT'])
                                                  ->count();
        }

        $view->with('sidebarStats', $stats);
    }
}
