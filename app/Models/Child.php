<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    // Ye fields form se save hongi
    protected $fillable = [
        'user_id',
        'name',
        'dob',
        'gender',
        'blood_group',
    ];

    // Ye bacha kis parent ka hai
    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Is bache ki kitni appointments hain
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}