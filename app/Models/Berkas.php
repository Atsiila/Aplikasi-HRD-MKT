<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'file_cv',
        'file_kk',
        'file_ktp',
        'file_akte',
    ];

    public $timestamps = true;

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
