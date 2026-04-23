<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = ['kode_pesanan', 'metode', 'jumlah_bayar', 'kembalian'];
}