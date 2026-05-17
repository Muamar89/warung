<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesan extends Model
{
    protected $table = 'pemesan';
    protected $primaryKey = 'id_pemesan';
    public $timestamps = false;

    protected $fillable = [
        'uuid',
        'tanggal',
        'nama_pemesan',
        'no_hp',
        'alamat',
        'pesan',
        'subtotal',
        'total',
        'lunas'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pemesan', 'id_pemesan');
    }
}
