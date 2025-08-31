<?php

namespace CodeHunger\Admin\Roles\Models;

use App\Models\Admin;
use CodeHunger\Admin\Users\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Role extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($role) {
            $role->slug = Str::slug($role->name, '-');
        });
    }

    public function permissions()
    {
        return $this->hasMany(RolePermission::class, 'role_id');
    }

    public function admins()
    {
        return $this->hasMany(Admin::class);
    }

    /**
     * Get the users associated with the role.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
