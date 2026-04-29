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
        Schema::create('racks', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // Contoh: RAK-01
        $table->string('name');
        // Relasi ke Gudang
        $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
        $table->string('category')->nullable();
        $table->integer('capacity')->default(0);
        $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('racks');
    }
};
