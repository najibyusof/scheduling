<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class User_Domain extends Model
{

	protected $table = 'users_domain';

    protected $fillable = [
        'users_id','domain_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User','users_id','users_id');
    }

    public function domain()
    {
        return $this->belongsTo('App\Domain','domain_id','id');
    }
}
