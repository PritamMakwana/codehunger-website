<?php

namespace App\Models;

use CodeHunger\Admin\Roles\Models\Role;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'role_id',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Define the relationship with the Role model.
     * An Admin belongs to a Role.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
