<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'tanggal_absen',
        'jam_masuk',
        'jam_keluar',
        'status',
        'note',
        'menit_telat',
        'potongan_gaji',
        'photo',
        'metode_absen',
        'face_distance',
        'latitude',
        'longitude',
        'distance_meters',
    ];
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
