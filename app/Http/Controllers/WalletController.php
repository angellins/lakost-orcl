<?php

namespace App\Http\Controllers;

use App\Models\OwnerWallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * GET /owner/wallet
     * Halaman utama wallet owner — tampilkan saldo dan ringkasan.
     */
    public function index()
    {
        $owner  = Auth::user();
        $wallet = OwnerWallet::with([
                        'transactions' => fn($q) => $q->limit(5),
                        'withdrawals'  => fn($q) => $q->limit(5),
                    ])
                    ->where('owner_id', $owner->id)
                    ->first();

        // Jika belum punya wallet (belum pernah ada booking verified)
        if (! $wallet) {
            return view('owner.wallet', [
                'owner'              => $owner,
                'wallet'             => null,
                'transaksiTerbaru'   => collect(),
                'withdrawalTerbaru'  => collect(),
                'totalPendapatan'    => 0,
                'totalDitarik'       => 0,
            ]);
        }

        $transaksiTerbaru  = $wallet->transactions()->limit(10)->get();
        $withdrawalTerbaru = $wallet->withdrawals()->limit(5)->get();

        return view('owner.wallet', compact(
            'owner',
            'wallet',
            'transaksiTerbaru',
            'withdrawalTerbaru'
        ));
    }

    /**
     * GET /owner/wallet/mutasi
     * Riwayat lengkap mutasi wallet owner dengan filter.
     */
    public function mutasi(Request $request)
    {
        $owner  = Auth::user();
        $wallet = OwnerWallet::where('owner_id', $owner->id)->first();

        if (! $wallet) {
            return redirect()->route('owner.wallet.index')
                ->with('error', 'Wallet belum tersedia.');
        }

        $query = WalletTransaction::where('wallet_id', $wallet->id);

        // Filter tipe mutasi
        if ($request->filled('tipe')) {
            $query->where('tipe', strtoupper($request->tipe));
        }

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereRaw(
                "TO_CHAR(created_at, 'YYYY-MM') = ?",
                [$request->bulan]
            );
        }

        $mutasi = $query->orderByDesc('created_at')->get();

        return view('owner.wallet-mutasi', compact('wallet', 'mutasi'));
    }
}
