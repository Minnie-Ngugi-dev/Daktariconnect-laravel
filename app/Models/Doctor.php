<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;
// fillavle mass assignment protection
    protected $fillable = [
        'hospital_id','name','email','phone','specialty',
        'qualification','bio','avatar','schedule_days',
        'schedule_start','schedule_end','slot_duration_minutes',
        'consultation_fee','status','added_by',
    ];

    protected $casts = [
        'schedule_days'    => 'array',
        'consultation_fee' => 'float',
    ];

    public function hospital()    { return $this->belongsTo(Hospital::class); }
    public function addedBy()     { return $this->belongsTo(User::class, 'added_by'); }
    public function appointments(){ return $this->hasMany(Appointment::class); }
}