<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu owner = satu wallet
        Schema::create('owner_wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->unique(); // 1 owner = 1 wallet

            // Saldo saat ini (hasil akumulasi dari transaksi yang sudah verified)
            $table->decimal('saldo', 15, 2)->default(0);

            // Total yang pernah masuk sepanjang waktu (untuk laporan)
            $table->decimal('total_masuk', 15, 2)->default(0);

            // Total yang sudah ditarik sepanjang waktu
            $table->decimal('total_ditarik', 15, 2)->default(0);

            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
        });

        DB::statement("
            CREATE SEQUENCE owner_wallets_id_seq
            START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE
        ");
        DB::statement("
            CREATE OR REPLACE TRIGGER owner_wallets_id_trg
            BEFORE INSERT ON owner_wallets
            FOR EACH ROW
            BEGIN
                IF :NEW.id IS NULL THEN
                    SELECT owner_wallets_id_seq.NEXTVAL INTO :NEW.id FROM dual;
                END IF;
            END;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP TRIGGER IF EXISTS owner_wallets_id_trg");
        DB::statement("DROP SEQUENCE IF EXISTS owner_wallets_id_seq");
        Schema::dropIfExists('owner_wallets');
    }
};
