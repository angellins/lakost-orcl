<?php

namespace App\Http\Controllers;

use App\Models\OwnerWallet;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WithdrawalController extends Controller
{
    // ============================================================
    // OWNER — Ajukan Penarikan Dana
    // ============================================================

    /**
     * GET /owner/withdrawal
     * Riwayat semua pengajuan penarikan milik owner.
     */
    public function index()
    {
        $owner       = Auth::user();
        $wallet      = OwnerWallet::where('owner_id', $owner->id)->first();
        $withdrawals = Withdrawal::where('owner_id', $owner->id)
                                 ->orderByDesc('created_at')
                                 ->get();

        return view('owner.withdrawal-index', compact('owner', 'wallet', 'withdrawals'));
    }

    /**
     * GET /owner/withdrawal/ajukan
     * Form ajukan penarikan dana.
     */
    public function form()
    {
        $owner  = Auth::user();
        $wallet = OwnerWallet::where('owner_id', $owner->id)->first();

        if (! $wallet || (float) $wallet->saldo <= 0) {
            return redirect()->route('owner.withdrawal.index')
                ->with('error', 'Saldo tidak mencukupi untuk melakukan penarikan.');
        }

        // Cek apakah ada withdrawal yang masih PENDING
        $adaPending = Withdrawal::where('owner_id', $owner->id)
                                ->where('status', Withdrawal::STATUS_PENDING)
                                ->exists();

        if ($adaPending) {
            return redirect()->route('owner.withdrawal.index')
                ->with('error', 'Anda masih memiliki pengajuan penarikan yang sedang diproses. Tunggu sampai selesai.');
        }

        return view('owner.withdrawal-form', compact('owner', 'wallet'));
    }

    /**
     * POST /owner/withdrawal
     * Owner submit pengajuan penarikan dana.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jumlah'          => 'required|numeric|min:10000',
            'nama_bank'       => 'required|string|max:100',
            'nama_rekening'   => 'required|string|max:150',
            'nomor_rekening'  => 'required|string|max:50',
            'catatan_owner'   => 'nullable|string|max:500',
        ], [
            'jumlah.min' => 'Minimum penarikan adalah Rp 10.000.',
        ]);

        $owner  = Auth::user();
        $wallet = OwnerWallet::where('owner_id', $owner->id)->first();

        if (! $wallet) {
            return back()->with('error', 'Wallet tidak ditemukan.');
        }

        if ((float) $wallet->saldo < (float) $request->jumlah) {
            return back()->with('error',
                'Saldo tidak mencukupi. Saldo Anda: Rp ' .
                number_format($wallet->saldo, 0, ',', '.')
            );
        }

        DB::beginTransaction();
        try {
            // Lock wallet — cek saldo sekali lagi setelah lock
            $wallet = OwnerWallet::lockForUpdate()
                                 ->where('owner_id', $owner->id)
                                 ->firstOrFail();

            if ((float) $wallet->saldo < (float) $request->jumlah) {
                DB::rollBack();
                return back()->with('error', 'Saldo tidak mencukupi (sudah berubah).');
            }

            // Buat pengajuan withdrawal
            $withdrawal = Withdrawal::create([
                'owner_id'       => $owner->id,
                'wallet_id'      => $wallet->id,
                'jumlah'         => $request->jumlah,
                'nama_bank'      => $request->nama_bank,
                'nama_rekening'  => $request->nama_rekening,
                'nomor_rekening' => $request->nomor_rekening,
                'catatan_owner'  => $request->catatan_owner,
                'status'         => Withdrawal::STATUS_PENDING,
            ]);

            // PENTING: Langsung kurangi saldo saat mengajukan
            // agar saldo tidak bisa dipakai dua kali (double spending)
            $keterangan = sprintf(
                'Pengajuan penarikan #%d ke %s a/n %s',
                $withdrawal->id,
                $request->nama_bank,
                $request->nama_rekening
            );

            $wallet->kurangiSaldo(
                jumlah       : (float) $request->jumlah,
                keterangan   : $keterangan,
                withdrawalId : $withdrawal->id
            );

            DB::commit();

            return redirect()->route('owner.withdrawal.index')
                ->with('success',
                    'Pengajuan penarikan Rp ' .
                    number_format($request->jumlah, 0, ',', '.') .
                    ' berhasil diajukan. Admin akan memproses dalam 1-3 hari kerja.'
                );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengajukan penarikan: ' . $e->getMessage());
        }
    }

    /**
     * GET /owner/withdrawal/{id}
     * Detail satu pengajuan penarikan.
     */
    public function detail(int $id)
    {
        $withdrawal = Withdrawal::with(['wallet', 'processedBy', 'walletTransaction'])
                                ->where('owner_id', Auth::id())
                                ->findOrFail($id);

        return view('owner.withdrawal-detail', compact('withdrawal'));
    }

    // ============================================================
    // ADMIN — Proses Withdrawal Owner
    // ============================================================

    /**
     * GET /admin/withdrawals
     * Daftar semua pengajuan penarikan — PENDING tampil paling atas.
     */
    public function indexAdmin()
    {
        $withdrawals = Withdrawal::with(['owner', 'wallet'])
                                 ->orderByRaw("CASE WHEN status = 'PENDING' THEN 0 ELSE 1 END")
                                 ->orderByDesc('created_at')
                                 ->get();

        return view('admin.withdrawal-index', compact('withdrawals'));
    }

    /**
     * GET /admin/withdrawals/{id}
     * Detail pengajuan penarikan untuk diproses admin.
     */
    public function detailAdmin(int $id)
    {
        $withdrawal = Withdrawal::with(['owner.wallet', 'processedBy', 'walletTransaction'])
                                ->findOrFail($id);

        return view('admin.withdrawal-detail', compact('withdrawal'));
    }

    /**
     * POST /admin/withdrawals/{id}/approve
     *
     * Admin setujui withdrawal setelah transfer manual ke rekening owner.
     * Saldo sudah dikurangi saat owner mengajukan, jadi di sini
     * hanya perlu update status dan upload bukti transfer admin.
     *
     * Tetap pakai DB::transaction() + lockForUpdate() untuk konsistensi data.
     */
    public function approve(Request $request, int $id)
    {
        $request->validate([
            'bukti_transfer_admin' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'catatan_admin'        => 'nullable|string|max:500',
        ], [
            'bukti_transfer_admin.required' => 'Bukti transfer ke owner wajib diupload.',
        ]);

        DB::beginTransaction();
        try {
            // Lock row withdrawal
            $withdrawal = Withdrawal::lockForUpdate()->findOrFail($id);

            if ($withdrawal->status !== Withdrawal::STATUS_PENDING) {
                DB::rollBack();
                return back()->with('error',
                    'Pengajuan ini sudah diproses sebelumnya (status: ' . $withdrawal->status . ').'
                );
            }

            // Simpan bukti transfer admin
            $path = $request->file('bukti_transfer_admin')
                            ->store('bukti_withdrawal', 'public');

            // Update withdrawal → APPROVED
            $withdrawal->update([
                'status'                => Withdrawal::STATUS_APPROVED,
                'bukti_transfer_admin'  => $path,
                'catatan_admin'         => $request->catatan_admin,
                'processed_by'          => Auth::id(),
                'processed_at'          => now(),
            ]);

            // Update referensi withdrawal_id di wallet_transaction terkait
            // (wallet_transaction sudah dibuat saat owner mengajukan withdrawal)
            WalletTransaction::where('withdrawal_id', $withdrawal->id)
                             ->update([
                                 'keterangan' => sprintf(
                                     'Penarikan #%d DISETUJUI - %s a/n %s rek. %s',
                                     $withdrawal->id,
                                     $withdrawal->nama_bank,
                                     $withdrawal->nama_rekening,
                                     $withdrawal->nomor_rekening
                                 )
                             ]);

            DB::commit();

            return redirect()->route('admin.withdrawal.index')
                ->with('success',
                    'Penarikan #' . $id . ' atas nama ' .
                    $withdrawal->owner->name . ' berhasil disetujui.'
                );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui penarikan: ' . $e->getMessage());
        }
    }

    /**
     * POST /admin/withdrawals/{id}/reject
     *
     * Admin tolak withdrawal → kembalikan saldo ke wallet owner.
     */
    public function reject(Request $request, int $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::beginTransaction();
        try {
            $withdrawal = Withdrawal::lockForUpdate()
                                    ->with('wallet')
                                    ->findOrFail($id);

            if ($withdrawal->status !== Withdrawal::STATUS_PENDING) {
                DB::rollBack();
                return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
            }

            // Update withdrawal → REJECTED
            $withdrawal->update([
                'status'        => Withdrawal::STATUS_REJECTED,
                'catatan_admin' => $request->catatan_admin,
                'processed_by'  => Auth::id(),
                'processed_at'  => now(),
            ]);

            // Kembalikan saldo ke wallet owner
            // karena saldo sudah dipotong saat pengajuan
            $wallet = OwnerWallet::lockForUpdate()->find($withdrawal->wallet_id);

            $keterangan = sprintf(
                'Pengembalian saldo - Penarikan #%d ditolak admin. Alasan: %s',
                $withdrawal->id,
                $request->catatan_admin
            );

            $wallet->tambahSaldo(
                jumlah     : (float) $withdrawal->jumlah,
                keterangan : $keterangan
            );

            // Hapus referensi withdrawal_id dari wallet_transaction
            // dan buat keterangan baru agar riwayat tetap jelas
            WalletTransaction::where('withdrawal_id', $withdrawal->id)
                             ->update([
                                 'keterangan' => sprintf(
                                     'Penarikan #%d DIBATALKAN (ditolak admin)',
                                     $withdrawal->id
                                 )
                             ]);

            DB::commit();

            return redirect()->route('admin.withdrawal.index')
                ->with('success',
                    'Penarikan #' . $id . ' ditolak. Saldo owner ' .
                    $withdrawal->owner->name . ' sudah dikembalikan.'
                );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak penarikan: ' . $e->getMessage());
        }
    }
}
