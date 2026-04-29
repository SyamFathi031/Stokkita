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
        Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Kategori (Elektronik, ATK, dll)
        $table->string('description')->nullable(); // Penjelasan singkat
        $table->unsignedBigInteger('parent_id')->nullable(); // Untuk kategori bertingkat (Induk)
        $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
        $table->timestamps();

        $table->foreign('parent_id')->references('id')->on('categories')->onDelete('set null');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
