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
        Schema::create('suppliers', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // Contoh: SUP-001
        $table->string('name');
        $table->string('pic_name')->nullable(); // Nama orang yang bisa dihubungi
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('city')->nullable();
        $table->integer('terms')->default(0); // Jatuh tempo dalam hari (14, 30, 45)
        $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
