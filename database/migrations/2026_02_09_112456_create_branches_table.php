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
        Schema::create('branches', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('code')->unique(); // Contoh: CBG-001
        $table->string('city');
        $table->string('manager')->nullable();
        $table->boolean('is_pusat')->default(false);
        $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
        $table->timestamps();
    });
    }

public function store(Request $request) {
    $request->validate([
        'name' => 'required',
        'code' => 'required|unique:branches',
        'city' => 'required',
    ]);

    \App\Models\Branch::create($request->all());

    // Berikan pesan sukses saat kembali ke dashboard
    return redirect('/dashboard?page=cabang')->with('success', 'Cabang baru berhasil ditambahkan!');
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
