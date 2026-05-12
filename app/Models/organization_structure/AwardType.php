<?php

namespace App\Models\organization_structure;

use App\Models\EmployeeLifecycle\Award;
use Illuminate\Database\Eloquent\Model;

class AwardType extends Model
{
    protected $guarded = ['id'];

    public function awards()
    {
        return $this->hasMany(Award::class, 'award_type_id', 'id');
    }
}