<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id','hospital_id','doctor_id',
        'appointment_date','appointment_time','reason','notes',
        'status','payment_status','amount_due','queue_position',
        'sha_covered','appointment_ref',
        'confirmed_at','completed_at','cancelled_at',
        'cancelled_by','cancellation_reason',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'confirmed_at'     => 'datetime',
        'completed_at'     => 'datetime',
        'cancelled_at'     => 'datetime',
        'amount_due'       => 'float',
    ];

    public function user()        { return $this->belongsTo(User::class); }
    public function hospital()    { return $this->belongsTo(Hospital::class); }
    public function doctor()      { return $this->belongsTo(Doctor::class); }
    public function payment()     { return $this->hasOne(Payment::class); }
    public function claim()       { return $this->hasOne(Claim::class); }
    public function cancelledBy() { return $this->belongsTo(User::class, 'cancelled_by'); }
}