<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Tabel utama booking ────────────────────────────────
        // Karena Oracle tidak support AUTO_INCREMENT native,
        // kita buat sequence + trigger manual via DB::statement.
        // Tapi karena pakai yajra/laravel-oci8, kita tetap pakai
        // Schema::create() dan tambahkan sequence lewat raw SQL.

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();                          // NUMBER(19) NOT NULL PRIMARY KEY
            $table->unsignedBigInteger('penyewa_id');
            $table->unsignedBigInteger('kamar_id');
            $table->unsignedBigInteger('kos_id');
            $table->unsignedBigInteger('owner_id');

            // Durasi sewa
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('durasi_bulan')->default(1);

            // Harga snapshot saat booking (jangan ambil dari kamar langsung,
            // karena harga kamar bisa berubah di masa depan)
            $table->decimal('harga_per_bulan', 15, 2);
            $table->decimal('total_harga', 15, 2);

            // Status alur booking
            // PENDING       → baru dibuat penyewa, belum bayar
            // WAITING_PAYMENT → menunggu penyewa upload bukti bayar
            // PAID          → penyewa sudah upload bukti
            // VERIFIED      → admin verifikasi pembayaran sukses
            // ACTIVE        → booking aktif / kamar ditempati
            // COMPLETED     → masa sewa selesai
            // CANCELLED     → dibatalkan
            // REJECTED      → ditolak admin
            $table->string('status', 20)->default('PENDING');

            // Pesan dari penyewa saat booking
            $table->text('pesan_penyewa')->nullable();

            // Catatan dari admin saat verifikasi
            $table->text('catatan_admin')->nullable();

            // Timestamps verifikasi
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable(); // admin user_id

            $table->timestamps();

            // Foreign keys
            $table->foreign('penyewa_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('kamar_id')->references('id')->on('kamar')->onDelete('restrict');
            $table->foreign('kos_id')->references('id')->on('kos')->onDelete('restrict');
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });

        // Sequence untuk Oracle auto-increment
        DB::statement("
            CREATE SEQUENCE bookings_id_seq
            START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE
        ");
        DB::statement("
            CREATE OR REPLACE TRIGGER bookings_id_trg
            BEFORE INSERT ON bookings
            FOR EACH ROW
            BEGIN
                IF :NEW.id IS NULL THEN
                    SELECT bookings_id_seq.NEXTVAL INTO :NEW.id FROM dual;
                END IF;
            END;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP TRIGGER IF EXISTS bookings_id_trg");
        DB::statement("DROP SEQUENCE IF EXISTS bookings_id_seq");
        Schema::dropIfExists('bookings');
    }
};
