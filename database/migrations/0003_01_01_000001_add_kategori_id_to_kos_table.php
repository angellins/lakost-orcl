<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('kos', 'kategori_id')) {
            Schema::table('kos', function (Blueprint $table) {
                $table->unsignedBigInteger('kategori_id')->nullable()->after('user_id');
                // Add FK if supported by your Oracle driver; otherwise manage constraint manually
                // $table->foreign('kategori_id')->references('id')->on('kategori')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('kos', 'kategori_id')) {
            Schema::table('kos', function (Blueprint $table) {
                // dropForeign might fail on Oracle if not created; ignore if so
                // $table->dropForeign(['kategori_id']);
                $table->dropColumn('kategori_id');
            });
        }
    }
};
