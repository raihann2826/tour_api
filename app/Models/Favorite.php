<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['user_id','package_id'];

    public function package() {
        return $this->belongsTo(Package::class, 'package_id', 'id');
    }
}
