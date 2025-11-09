<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'commission_id',
        'revision_id',
        'archive_id',
        'amount',
        'method',
        'status',
        'paid_at'
    ];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function revision()
    {
        return $this->belongsTo(Revision::class);
    }

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function cashbank()
    {
        return $this->hasOne(CashBank::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
