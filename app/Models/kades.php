<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kades extends Model
{
    
    protected $fillable = ['name', 'jabatan_id', 'wilayah_id', 'user_id', 'uraian', 'image'];

    function wilayah() {
        return $this->belongsTo(wilayah::class);
    }

    function jabatan() {
        return $this->belongsTo(jabatan::class);
    }

    function user() {
        return $this->belongsTo(user::class);
    }
}
