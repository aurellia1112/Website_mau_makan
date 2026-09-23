<?php

namespace App\Models;

// Import model yang dibutuhkan
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    // Tambahkan properti nama tabel jika database memakai 'food'
    protected $table = 'food';

    // Daftarkan 'image' di $fillable agar data gambar bisa disimpan/di-update
    protected $fillable = [
        'name',
        'category',
        'price',
        'description',
        'image',
    ];
}