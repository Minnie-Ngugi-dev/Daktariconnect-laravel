<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','hospital_id','appointment_id',
        'rating','comment','is_anonymous',
    ];

    protected $casts = ['is_anonymous' => 'boolean'];

    public function user()        { return $this->belongsTo(User::class); }
    public function hospital()    { return $this->belongsTo(Hospital::class); }
    public function appointment() { return $this->belongsTo(Appointment::class); }
}