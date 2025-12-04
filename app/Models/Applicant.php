<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Applicant extends Model
{
    protected $table = 'applicants';
    use HasFactory;

    protected $fillable = [
        'full_name',
        'family_card_number',
        'gender',
        'school_origin',
        'email',
        'phone_number',
        'experience',
        'address',
        'user_id',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
