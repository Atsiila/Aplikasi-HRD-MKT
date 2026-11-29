<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cutis extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'tanggal_mulai',
        'tanggal_selesai',
        'kategori_cuti',
        'alasan',
        'status_cuti',
    ];

    public $timestamps = true;

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
