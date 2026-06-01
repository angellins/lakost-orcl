<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('wallet_id');

            $table->decimal('jumlah', 15, 2);

            // Info rekening tujuan penarikan (diisi owner saat mengajukan)
            $table->string('nama_bank', 100);
            $table->string('nama_rekening', 150);
            $table->string('nomor_rekening', 50);

            // Catatan/alasan dari owner
            $table->text('catatan_owner')->nullable();

            // Status pengajuan penarikan
            // PENDING   → baru diajukan owner
            // APPROVED  → disetujui admin, dana sudah ditransfer
            // REJECTED  → ditolak admin
            $table->string('status', 20)->default('PENDING');

            // Bukti transfer dari admin ke owner
            $table->string('bukti_transfer_admin', 500)->nullable();

            // Catatan dari admin waktu approve/reject
            $table->text('catatan_admin')->nullable();

            // Admin yang memproses
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('wallet_id')->references('id')->on('owner_wallets')->onDelete('restrict');
            $table->foreign('processed_by')->references('id')->on('users')->onDelete('set null');
        });

        DB::statement("
            CREATE SEQUENCE withdrawals_id_seq
            START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE
        ");
        DB::statement("
            CREATE OR REPLACE TRIGGER withdrawals_id_trg
            BEFORE INSERT ON withdrawals
            FOR EACH ROW
            BEGIN
                IF :NEW.id IS NULL THEN
                    SELECT withdrawals_id_seq.NEXTVAL INTO :NEW.id FROM dual;
                END IF;
            END;
        ");

        // Tambah FK withdrawal_id ke wallet_transactions setelah tabel withdrawals ada
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->foreign('withdrawal_id')
                  ->references('id')
                  ->on('withdrawals')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropForeign(['withdrawal_id']);
        });

        DB::statement("DROP TRIGGER IF EXISTS withdrawals_id_trg");
        DB::statement("DROP SEQUENCE IF EXISTS withdrawals_id_seq");
        Schema::dropIfExists('withdrawals');
    }
};
