<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblNama extends Model
{
    protected $table = 'tbl_nama';

    protected $fillable = [
        'nama',
    ];
}
