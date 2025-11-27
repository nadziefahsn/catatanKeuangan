<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $primaryKey = 'id';

    protected $fillable=[
        'tgl_transaksi',
        'kategori',
        'keterangan',
        'jenis_transaksi',
        'nominal',
    ];
}
