<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAccess extends Model
{
    use HasFactory;

    protected $table = 'user_access';
    protected $primaryKey = 'id';
    protected $dateFormat = 'Y-m-d H:i:s';

    // public function users()
    // {
    //     return $this->hasMany('App\Models\User', 'role_id', 'id');
    // }

    // public function getRoleResources()
    // {
    //     return explode(',', $this->role_resources);
    // }

    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id', 'id');
    }

    public function getRoleResources()
    {
        return $this->role_resources
            ? explode(',', $this->role_resources)
            : [];
    }
}
