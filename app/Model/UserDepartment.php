<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserDepartment extends Model
{
    protected $table = 'user_department';

    protected $fillable = [
        'users_id','department_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User','users_id','users_id');
    }

    public function departments()
    {
        return $this->belongsTo('App\Department','department_id','id');
    }
}
