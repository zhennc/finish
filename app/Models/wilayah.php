<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wilayah extends Model
{
    
    protected $fillable = ['name'];

    function kades() {
        return $this->hasMany(kades::class);
    }
}
