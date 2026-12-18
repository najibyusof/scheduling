<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'user_roles';

    protected $fillable = [
        'users_id','role_id','campus_id','department_id'
    ];

    public function user()
    {
        return $this->belongsTo('App\User','users_id','users_id');
    }

    public function roles()
    {
        return $this->belongsTo('Spatie\Permission\Models\Role','role_id','id');
    }

    public function campus()
    {
        return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function department()
    {
        return $this->belongsTo('App\Model\Zone','department_id','id');
    }
}
