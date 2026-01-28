<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id','nama','lokasi','kategori','durasi','penginapan','fasilitas','harga_mulai','rating','image_url'
    ];

    protected $casts = [
        'fasilitas' => 'array'
    ];
}
