<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $table = 'template';
    protected $primaryKey = 'id_template';
    public $timestamps = false;

    protected $fillable = [
        'nama_toko',
        'gambar_logo',
        'gambar_slide',
        'alamat_toko',
        'fb_toko',
        'ig_toko',
        'store_ongkir',
        'store_admin_phone',
        'store_opened_message',
        'cara_order',
        'hubungi_kami',
        'updated_by',
        'updated_date'
    ];
}
