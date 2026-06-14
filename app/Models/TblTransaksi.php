<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblTransaksi extends Model
{
    protected $table = 'tbl_transaksi';

    protected $fillable = [
        'tanggal',
        'no_transaksi',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];
}
