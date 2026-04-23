<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $fillable = ['kode_pesanan', 'menu_id', 'jumlah', 'subtotal'];
    
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}