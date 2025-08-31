<?php

namespace CodeHunger\Admin\Plans\Models;

use CodeHunger\Admin\Plans\Models\PlanFeature;
use CodeHunger\Admin\Users\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan  extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function features()
    {
        return $this->hasMany(PlanFeature::class, 'plan_id');
    }

    /**
     * Get the users associated with the plan.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
