<?php

namespace App\Models;

// Import model yang dibutuhkan
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Gunakan HasFactory untuk mempermudah pembuatan data dummy
    use HasFactory;

    // Tentukan nama tabel jika berbeda dari konvensi Laravel
    protected $guarded = ['id'];

    //Relasi : 1 Pesanan punya banyak detail item
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }
}
