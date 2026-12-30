<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Ye fields form se save hongi
    protected $fillable = [
        'child_id',
        'hospital_id',
        'vaccine_id', 
        'preferred_date',
        'status',
    ];

    // Ye appointment kis bache ki hai
    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    // Ye appointment kis hospital ki hai
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    // Ye appointment kis vaccine ki hai
    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }
}