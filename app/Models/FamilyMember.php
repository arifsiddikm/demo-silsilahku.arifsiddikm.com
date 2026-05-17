<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    protected $fillable = [
        'silsilah_id', 'user_id', 'name', 'gender',
        'birth_date', 'death_date', 'birth_place', 'occupation',
        'bio', 'photo', 'phone', 'email', 'address',
        'pos_x', 'pos_y',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'death_date' => 'date',
    ];

    public function silsilah()  { return $this->belongsTo(Silsilah::class); }
    public function user()      { return $this->belongsTo(User::class); }

    public function relationsFrom()
    {
        return $this->hasMany(FamilyRelation::class, 'member_from_id');
    }

    public function relationsTo()
    {
        return $this->hasMany(FamilyRelation::class, 'member_to_id');
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && file_exists(public_path('storage/' . $this->photo))) {
            return asset('storage/' . $this->photo);
        }
        return asset('images/default-avatar-' . ($this->gender === 'female' ? 'female' : 'male') . '.svg');
    }
}
