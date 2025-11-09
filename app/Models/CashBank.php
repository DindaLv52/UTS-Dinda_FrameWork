<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashBank extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'commission_id',
        'archive_id',
        'description',
        'amount',
        'type',
        'transaction_date',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }
}
