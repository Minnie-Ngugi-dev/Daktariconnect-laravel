<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'claim_id','raised_by','dispute_ref',
        'issue_description','evidence_path',
        'status','resolution_notes',
        'resolved_by','resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function claim()      { return $this->belongsTo(Claim::class); }
    public function raisedBy()   { return $this->belongsTo(User::class, 'raised_by'); }
    public function resolvedBy() { return $this->belongsTo(User::class, 'resolved_by'); }
}