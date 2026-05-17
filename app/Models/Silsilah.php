<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Silsilah extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'cover_photo', 'member_count'];

    public function user()       { return $this->belongsTo(User::class); }
    public function members()    { return $this->hasMany(FamilyMember::class); }
    public function relations()  { return $this->hasMany(FamilyRelation::class); }

    public function updateMemberCount(): void
    {
        $this->update(['member_count' => $this->members()->count()]);
    }
}
