<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'parent_id', 'status'];

    // Relasi ke Induk Kategori
    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relasi ke Produk (untuk menghitung "Jumlah Produk")
    public function products() {
        return $this->hasMany(Product::class, 'category', 'name'); 
        // Note: Sebaiknya nanti produk menyimpan category_id, bukan nama kategori.
    }
}