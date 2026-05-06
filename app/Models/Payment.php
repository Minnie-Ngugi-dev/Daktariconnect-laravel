<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    // FIX: Added SoftDeletes so cascade deletes don't orphan payment records
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appointment_id','user_id',
        'mpesa_checkout_request_id','mpesa_merchant_request_id',
        'mpesa_receipt_number','phone','amount','status',
        'result_description','result_code','raw_callback','paid_at',
    ];

    protected $casts = [
        'raw_callback' => 'array',
        'paid_at'      => 'datetime',
        'amount'       => 'float',
        'result_code'  => 'integer',
    ];

    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function user()        { return $this->belongsTo(User::class); }
}