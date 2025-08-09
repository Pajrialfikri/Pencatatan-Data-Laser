<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLaser extends Model
{
    protected $table = 'jenis_laser';
    
    protected $fillable = [
        'nama_jenis',
    ];
}
