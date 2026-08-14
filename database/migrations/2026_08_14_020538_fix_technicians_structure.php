<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Tambahkan kolom baru hanya jika belum ada.
         */

        if (!Schema::hasColumn('technicians', 'kode_teknisi')) {
            Schema::table('technicians', function (Blueprint $table) {
                $table->string('kode_teknisi')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('technicians', 'status')) {
            Schema::table('technicians', function (Blueprint $table) {
                $table->string('status')
                    ->default('Aktif')
                    ->after('no_telepon');
            });
        }

        /*
         * Isi kode teknisi untuk data lama.
         * Contoh: TKN-001, TKN-002, dst.
         */

        $technicians = DB::table('technicians')
            ->orderBy('id')
            ->get();

        foreach ($technicians as $technician) {
            if (empty($technician->kode_teknisi)) {
                DB::table('technicians')
                    ->where('id', $technician->id)
                    ->update([
                        'kode_teknisi' => 'TKN-' . str_pad(
                            $technician->id,
                            3,
                            '0',
                            STR_PAD_LEFT
                        ),
                    ]);
            }
        }

        /*
         * Hapus kolom jabatan lama.
         */

        if (Schema::hasColumn('technicians', 'jabatan')) {
            Schema::table('technicians', function (Blueprint $table) {
                $table->dropColumn('jabatan');
            });
        }

        /*
         * Jadikan kode teknisi unique setelah semua data
         * lama sudah memiliki kode.
         */

        try {
            Schema::table('technicians', function (Blueprint $table) {
                $table->unique('kode_teknisi');
            });
        } catch (\Throwable $e) {
            // Abaikan bila unique index sudah ada.
        }
    }

    public function down(): void
    {
        /*
         * Untuk sementara tidak mengembalikan struktur lama,
         * agar data teknisi tetap aman.
         */
    }
};