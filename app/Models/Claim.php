<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Claim extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appointment_id','hospital_id','claim_ref',
        'icd10_code','icd10_description','treatment_notes',
        'amount_claimed','amount_approved','amount_paid',
        'status','sha_reference','evidence_path',
        'submitted_at','approved_at','paid_at',
        'rejected_at','rejection_reason','submitted_by',
    ];

    protected $casts = [
        'submitted_at'   => 'datetime',
        'approved_at'    => 'datetime',
        'paid_at'        => 'datetime',
        'rejected_at'    => 'datetime',
        'amount_claimed' => 'float',
        'amount_approved'=> 'float',
        'amount_paid'    => 'float',
    ];

    public function appointment()  { return $this->belongsTo(Appointment::class); }
    public function hospital()     { return $this->belongsTo(Hospital::class); }
    public function submittedBy()  { return $this->belongsTo(User::class, 'submitted_by'); }
    public function disputes()     { return $this->hasMany(Dispute::class); }
}