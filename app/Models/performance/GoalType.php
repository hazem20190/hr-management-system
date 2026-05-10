<?php

namespace App\Models\performance;

use Illuminate\Database\Eloquent\Model;

class GoalType extends Model
{
    protected $guarded = ['id'];

    public function goals()
    {
        return $this->hasMany(goal::class, 'goal_type_id', 'id');
    }

}
