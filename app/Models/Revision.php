<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
     use HasFactory;

    protected $fillable = [
        'commission_id', 'feedback', 'revision_file', 'status'
    ];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }
}
