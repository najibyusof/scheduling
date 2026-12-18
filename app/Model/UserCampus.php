<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserCampus extends Model
{
    protected $table = 'user_campus';

    protected $fillable = [
        'users_id','campus_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User','users_id','users_id');
    }

    public function campuses()
    {
        return $this->belongsTo('App\Campus','campus_id','id');
    }
}
