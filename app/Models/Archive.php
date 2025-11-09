<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
     use HasFactory;

    protected $fillable = ['commission_id', 'final_artwork', 'archived_at'];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }
}
