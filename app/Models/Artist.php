<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_artist',
        'email',
        'telepon',
        'alamat',
        'spesialisasi'
    ];

    // Relasi ke commission (setiap artist bisa punya banyak commission)
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
