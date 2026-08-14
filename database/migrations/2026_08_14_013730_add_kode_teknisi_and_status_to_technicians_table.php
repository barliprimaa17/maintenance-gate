<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('technicians', function (Blueprint $table) {

            $table->string('kode_teknisi')
                ->nullable()
                ->after('id');

            $table->string('status')
                ->default('Aktif')
                ->after('no_telepon');

        });

        // Isi kode teknisi untuk data lama
        $technicians = DB::table('technicians')
            ->orderBy('id')
            ->get();

        foreach ($technicians as $technician) {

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

        // Setelah semua data lama memiliki kode,
        // jadikan kolom unique
        Schema::table('technicians', function (Blueprint $table) {
            $table->unique('kode_teknisi');
        });

        // Hapus kolom jabatan lama
        Schema::table('technicians', function (Blueprint $table) {
            $table->dropColumn('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('technicians', function (Blueprint $table) {

            $table->string('jabatan')
                ->nullable()
                ->after('nama');

            $table->dropUnique(['kode_teknisi']);

            $table->dropColumn([
                'kode_teknisi',
                'status',
            ]);
        });
    }
};