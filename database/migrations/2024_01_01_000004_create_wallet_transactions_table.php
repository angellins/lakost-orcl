<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat setiap mutasi saldo wallet owner
        // Setiap kali saldo berubah (masuk atau keluar), catat di sini
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wallet_id');
            $table->unsignedBigInteger('owner_id');

            // Referensi ke transaksi asal (opsional, bisa null untuk koreksi manual)
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('withdrawal_id')->nullable();

            // CREDIT = uang masuk ke wallet owner
            // DEBIT  = uang keluar dari wallet owner (penarikan)
            $table->string('tipe', 10); // CREDIT / DEBIT

            $table->decimal('jumlah', 15, 2);

            // Saldo sebelum dan sesudah mutasi (untuk audit trail)
            $table->decimal('saldo_sebelum', 15, 2);
            $table->decimal('saldo_sesudah', 15, 2);

            // Keterangan singkat mutasi
            // Contoh: "Pendapatan booking #12 - Kamar Standar"
            $table->string('keterangan', 500)->nullable();

            $table->timestamps();

            $table->foreign('wallet_id')->references('id')->on('owner_wallets')->onDelete('restrict');
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set null');
            // withdrawal_id FK akan ditambah setelah tabel withdrawals dibuat
        });

        DB::statement("
            CREATE SEQUENCE wallet_transactions_id_seq
            START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE
        ");
        DB::statement("
            CREATE OR REPLACE TRIGGER wallet_transactions_id_trg
            BEFORE INSERT ON wallet_transactions
            FOR EACH ROW
            BEGIN
                IF :NEW.id IS NULL THEN
                    SELECT wallet_transactions_id_seq.NEXTVAL INTO :NEW.id FROM dual;
                END IF;
            END;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP TRIGGER IF EXISTS wallet_transactions_id_trg");
        DB::statement("DROP SEQUENCE IF EXISTS wallet_transactions_id_seq");
        Schema::dropIfExists('wallet_transactions');
    }
};
