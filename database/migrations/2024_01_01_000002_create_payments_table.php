<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('penyewa_id');

            // Jumlah yang harus dibayar
            $table->decimal('jumlah', 15, 2);

            // Metode pembayaran yang dipilih penyewa
            // TRANSFER_BANK / VIRTUAL_ACCOUNT / dll
            $table->string('metode_pembayaran', 50)->nullable();

            // Nama bank pengirim dan nomor rekening pengirim
            $table->string('bank_pengirim', 100)->nullable();
            $table->string('nama_pengirim', 150)->nullable();
            $table->string('nomor_rekening_pengirim', 50)->nullable();

            // Bukti transfer — path file di storage
            $table->string('bukti_transfer', 500)->nullable();

            // Tanggal penyewa klaim sudah transfer
            $table->timestamp('tanggal_bayar')->nullable();

            // Status pembayaran
            // PENDING       → belum upload bukti
            // UPLOADED      → bukti sudah diupload, menunggu admin
            // VERIFIED      → admin konfirmasi pembayaran valid
            // REJECTED      → admin tolak (bukti tidak valid)
            $table->string('status', 20)->default('PENDING');

            // Catatan admin waktu verifikasi/tolak
            $table->text('catatan_verifikasi')->nullable();

            // Siapa admin yang verifikasi
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('restrict');
            $table->foreign('penyewa_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });

        DB::statement("
            CREATE SEQUENCE payments_id_seq
            START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE
        ");
        DB::statement("
            CREATE OR REPLACE TRIGGER payments_id_trg
            BEFORE INSERT ON payments
            FOR EACH ROW
            BEGIN
                IF :NEW.id IS NULL THEN
                    SELECT payments_id_seq.NEXTVAL INTO :NEW.id FROM dual;
                END IF;
            END;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP TRIGGER IF EXISTS payments_id_trg");
        DB::statement("DROP SEQUENCE IF EXISTS payments_id_seq");
        Schema::dropIfExists('payments');
    }
};
