<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    protected $table = 'payments';
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'payment_date',
        'amount',
        'proof',
        'status',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}
