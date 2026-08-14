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
         * Tambah kode komponen
         */
        if (!Schema::hasColumn('components', 'kode_komponen')) {

            Schema::table('components', function (Blueprint $table) {
                $table->string('kode_komponen')
                    ->nullable()
                    ->after('id');
            });
        }

        /*
         * Tambah jenis komponen
         */
        if (!Schema::hasColumn('components', 'jenis_komponen')) {

            Schema::table('components', function (Blueprint $table) {
                $table->string('jenis_komponen')
                    ->nullable()
                    ->after('nama_komponen');
            });
        }

        /*
         * Tambah merek
         */
        if (!Schema::hasColumn('components', 'merek')) {

            Schema::table('components', function (Blueprint $table) {
                $table->string('merek')
                    ->nullable()
                    ->after('jenis_komponen');
            });
        }

        /*
         * Tambah model / tipe
         */
        if (!Schema::hasColumn('components', 'model_tipe')) {

            Schema::table('components', function (Blueprint $table) {
                $table->string('model_tipe')
                    ->nullable()
                    ->after('merek');
            });
        }

        /*
         * Tambah status
         */
        if (!Schema::hasColumn('components', 'status')) {

            Schema::table('components', function (Blueprint $table) {
                $table->string('status')
                    ->default('Normal')
                    ->after('model_tipe');
            });
        }

        /*
         * Tambah tanggal pemasangan
         */
        if (!Schema::hasColumn('components', 'tanggal_pemasangan')) {

            Schema::table('components', function (Blueprint $table) {
                $table->date('tanggal_pemasangan')
                    ->nullable()
                    ->after('status');
            });
        }

        /*
         * Isi kode komponen untuk data lama
         */
        $components = DB::table('components')
            ->orderBy('id')
            ->get();

        foreach ($components as $component) {

            if (empty($component->kode_komponen)) {

                DB::table('components')
                    ->where('id', $component->id)
                    ->update([
                        'kode_komponen' => 'CMP-' . str_pad(
                            $component->id,
                            3,
                            '0',
                            STR_PAD_LEFT
                        ),
                    ]);
            }
        }

        /*
         * Jadikan kode komponen unik
         */
        try {

            Schema::table('components', function (Blueprint $table) {
                $table->unique('kode_komponen');
            });

        } catch (\Throwable $e) {
            // Abaikan jika index unique sudah ada.
        }

        /*
         * Hapus field lama
         */
        $columnsToRemove = [];

        if (Schema::hasColumn('components', 'kategori')) {
            $columnsToRemove[] = 'kategori';
        }

        if (Schema::hasColumn('components', 'kondisi')) {
            $columnsToRemove[] = 'kondisi';
        }

        if (Schema::hasColumn('components', 'keterangan')) {
            $columnsToRemove[] = 'keterangan';
        }

        if (!empty($columnsToRemove)) {

            Schema::table('components', function (Blueprint $table) use ($columnsToRemove) {
                $table->dropColumn($columnsToRemove);
            });
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan struktur lama agar data komponen tetap aman.
    }
};