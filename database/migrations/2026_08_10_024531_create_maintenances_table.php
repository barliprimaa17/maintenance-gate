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
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gate_id')
                ->constrained('gates')
                ->cascadeOnDelete();

            $table->foreignId('component_id')
                ->constrained('components')
                ->cascadeOnDelete();

            $table->foreignId('technician_id')
                ->constrained('technicians')
                ->cascadeOnDelete();

            $table->date('tanggal_maintenance');

            $table->enum('jenis_maintenance', [
                'Preventive',
                'Corrective'
            ]);

            $table->enum('kondisi_sebelum', [
                'Baik',
                'Perlu Perawatan',
                'Rusak'
            ]);

            $table->text('masalah')->nullable();

            $table->text('tindakan');

            $table->enum('kondisi_sesudah', [
                'Baik',
                'Perlu Perawatan',
                'Rusak'
            ]);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
