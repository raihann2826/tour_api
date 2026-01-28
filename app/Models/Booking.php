<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id','package_id','tanggal','jumlah_orang','total','status'];

    public function package() {
        return $this->belongsTo(Package::class, 'package_id', 'id');
    }

    public function participants() {
        return $this->hasMany(Participant::class);
    }
}
