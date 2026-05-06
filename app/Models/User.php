<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name','email','password','role','phone',
        'national_id','status','avatar','sha_status','last_login_at',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'password'          => 'hashed',
    ];

    public function isPatient(): bool       { return $this->role === 'patient'; }
    public function isHospitalAdmin(): bool { return $this->role === 'hospital_admin'; }
    public function isSystemAdmin(): bool   { return $this->role === 'system_admin'; }

    public function hospital()      { return $this->hasOne(Hospital::class); }
    public function appointments()  { return $this->hasMany(Appointment::class); }
    public function payments()      { return $this->hasMany(Payment::class); }
    public function disputes()      { return $this->hasMany(Dispute::class, 'raised_by'); }
    public function reviews()       { return $this->hasMany(Review::class); }
    public function notifications() { return $this->hasMany(Notification::class); }

    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return null;
    }

    protected $appends = ['avatar_url'];
}