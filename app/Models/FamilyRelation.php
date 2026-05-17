<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyRelation extends Model
{
    protected $fillable = ['silsilah_id', 'member_from_id', 'member_to_id', 'relation_type'];

    public function silsilah()    { return $this->belongsTo(Silsilah::class); }
    public function memberFrom()  { return $this->belongsTo(FamilyMember::class, 'member_from_id'); }
    public function memberTo()    { return $this->belongsTo(FamilyMember::class, 'member_to_id'); }
}
