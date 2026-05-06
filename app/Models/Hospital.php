<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospital extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id','name','slug','description','email','phone',
        'address','county','sub_county','latitude','longitude',
        'specialty','services','sha_status','sha_code','sha_expiry_date',
        'level','type','status','verified_by','verified_at',
        'logo','cover_image','rating','total_ratings',
    ];

    protected $casts = [
        'services'    => 'array',
        'verified_at' => 'datetime',
        'rating'      => 'float',
    ];

    public function user()         { return $this->belongsTo(User::class, 'user_id'); }
    public function doctors()      { return $this->hasMany(Doctor::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
    public function claims()       { return $this->hasMany(Claim::class); }
    // FIX: Missing reviews relationship
    public function reviews()      { return $this->hasMany(Review::class); }

    public function scopeActive($query)                  { return $query->where('status', 'active'); }
    public function scopeShaActive($query)               { return $query->where('sha_status', 'active'); }
    public function scopeByCounty($query, $county)       { return $query->where('county', 'like', "%{$county}%"); }
    public function scopeBySpecialty($query, $specialty) { return $query->where('specialty', 'like', "%{$specialty}%"); }
}