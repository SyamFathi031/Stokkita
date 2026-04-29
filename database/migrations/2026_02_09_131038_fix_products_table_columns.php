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
        Schema::table('products', function (Blueprint $table) {
        // Menghapus kolom price yang lama jika masih ada
        if (Schema::hasColumn('products', 'price')) {
            $table->dropColumn('price');
        }
        
        // Memastikan kolom baru sudah ada atau menambahkannya
        if (!Schema::hasColumn('products', 'purchase_price')) {
            $table->integer('purchase_price')->default(0)->after('sku');
        }
        if (!Schema::hasColumn('products', 'selling_price')) {
            $table->integer('selling_price')->default(0)->after('purchase_price');
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
