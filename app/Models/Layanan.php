<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function detail_transaksi() {
        return $this->hasMany(DetailTransaksi::class, 'layanan_id', 'id');
    }
}
