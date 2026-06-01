<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerWallet extends Model
{
    protected $table      = 'owner_wallets';
    protected $primaryKey = 'id';

    protected $fillable = [
        'owner_id',
        'saldo',
        'total_masuk',
        'total_ditarik',
    ];

    protected $casts = [
        'saldo'         => 'decimal:2',
        'total_masuk'   => 'decimal:2',
        'total_ditarik' => 'decimal:2',
    ];

    // ── Accessors ─────────────────────────────────────────────
    public function getSaldoFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->saldo, 0, ',', '.');
    }

    public function getTotalMasukFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_masuk, 0, ',', '.');
    }

    public function getTotalDitarikFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_ditarik, 0, ',', '.');
    }

    // ── Business Logic ────────────────────────────────────────

    /**
     * Tambah saldo owner ketika admin verifikasi pembayaran.
     * Otomatis membuat catatan di wallet_transactions.
     */
    public function tambahSaldo(float $jumlah, string $keterangan, ?int $bookingId = null): WalletTransaction
    {
        $saldoSebelum = (float) $this->saldo;
        $saldoSesudah = $saldoSebelum + $jumlah;

        $this->update([
            'saldo'       => $saldoSesudah,
            'total_masuk' => (float) $this->total_masuk + $jumlah,
        ]);

        return WalletTransaction::create([
            'wallet_id'      => $this->id,
            'owner_id'       => $this->owner_id,
            'booking_id'     => $bookingId,
            'tipe'           => WalletTransaction::TIPE_CREDIT,
            'jumlah'         => $jumlah,
            'saldo_sebelum'  => $saldoSebelum,
            'saldo_sesudah'  => $saldoSesudah,
            'keterangan'     => $keterangan,
        ]);
    }

    /**
     * Kurangi saldo owner ketika penarikan disetujui admin.
     */
    public function kurangiSaldo(float $jumlah, string $keterangan, ?int $withdrawalId = null): WalletTransaction
    {
        if ((float) $this->saldo < $jumlah) {
            throw new \Exception('Saldo tidak mencukupi untuk penarikan.');
        }

        $saldoSebelum = (float) $this->saldo;
        $saldoSesudah = $saldoSebelum - $jumlah;

        $this->update([
            'saldo'         => $saldoSesudah,
            'total_ditarik' => (float) $this->total_ditarik + $jumlah,
        ]);

        return WalletTransaction::create([
            'wallet_id'     => $this->id,
            'owner_id'      => $this->owner_id,
            'withdrawal_id' => $withdrawalId,
            'tipe'          => WalletTransaction::TIPE_DEBIT,
            'jumlah'        => $jumlah,
            'saldo_sebelum' => $saldoSebelum,
            'saldo_sesudah' => $saldoSesudah,
            'keterangan'    => $keterangan,
        ]);
    }

    // ── Relationships ─────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id')
                    ->orderByDesc('created_at');
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class, 'wallet_id')
                    ->orderByDesc('created_at');
    }
}
