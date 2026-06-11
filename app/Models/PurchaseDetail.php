<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    protected $fillable = [
        'id_purchase',
        'id_buku',
        'jumlah_beli',    
        'harga_beli',    
        'subtotal'
    ];
}
