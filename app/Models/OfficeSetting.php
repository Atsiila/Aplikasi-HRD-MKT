<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kantor',
        'latitude',
        'longitude',
        'radius_meters',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'office_setting_id');
    }
}
