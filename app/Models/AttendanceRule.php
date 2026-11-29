<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'jam_masuk_maksimal',
        'toleransi_menit',
        'jam_pulang_minimal',
        'potongan_telat',
        'potong_gaji_otomatis',
    ];

    protected $casts = [
        'potong_gaji_otomatis' => 'boolean',
    ];
}
