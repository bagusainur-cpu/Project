<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pengalamankerja extends Model
{
    protected $table = 'pengalaman_kerja';
protected $fillable = ['nama', 'jabatan', 'tahun_masuk', 'tahun_keluar'];
}
