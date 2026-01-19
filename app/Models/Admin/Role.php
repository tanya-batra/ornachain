<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    public function permissions()
    {
        return $this->hasMany(\App\Models\Admin\RolePermission::class, 'role_id');
    }
}
