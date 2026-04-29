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
        // Menghapus kolom 'price' lama yang menyebabkan error
        if (Schema::hasColumn('products', 'price')) {
            $table->dropColumn('price');
        }
        
        // Memastikan kolom baru sudah ada dengan nilai default agar tidak error lagi
        if (!Schema::hasColumn('products', 'purchase_price')) {
            $table->bigInteger('purchase_price')->default(0)->after('sku');
        }
        if (!Schema::hasColumn('products', 'selling_price')) {
            $table->bigInteger('selling_price')->default(0)->after('purchase_price');
        }
        if (!Schema::hasColumn('products', 'category')) {
            $table->string('category')->nullable()->after('sku');
        }
        if (!Schema::hasColumn('products', 'location')) {
            $table->string('location')->nullable()->after('category');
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
