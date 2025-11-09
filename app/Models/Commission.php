<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'nama_klien',
        'art_style',
        'kontak',
        'price',
        'description',
        'status',
        'reference_image',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function revisions()
    {
        return $this->hasMany(Revision::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function archive()
    {
        return $this->hasOne(Archive::class);
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function artStyle()
    {
        return $this->belongsTo(ArtStyle::class);
    }
}
