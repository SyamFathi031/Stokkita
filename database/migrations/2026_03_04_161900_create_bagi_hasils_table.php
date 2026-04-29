<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bagi_hasils', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('mechanic_id')
                ->constrained('mechanics')
                ->onDelete('cascade');

            $table->foreignId('transaction_id')
                ->nullable()
                ->constrained('transactions')
                ->onDelete('set null');

            // Data Slip
            $table->string('invoice_number')->nullable();
            $table->string('service_name')->nullable();

            // Keuangan
            $table->decimal('harga_jasa', 15, 2)->default(0);
            $table->decimal('persentase', 5, 2)->default(0);   // 0–100
            $table->decimal('bonus_lembur', 15, 2)->default(0);
            $table->decimal('potongan_bahan', 15, 2)->default(0);
            $table->decimal('total_bagi_hasil', 15, 2)->default(0);

            // Tanggal & Status
            $table->date('tanggal');
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['pending', 'dibayar'])->default('pending');

            // Keterangan tambahan
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bagi_hasils');
    }
};