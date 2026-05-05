<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jabatan extends Model
{
    protected $fillable = ['name'];

    function kades() {
        return $this->hasMany(kades::class);
    }
}
