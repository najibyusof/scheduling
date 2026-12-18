<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Domain extends Model
{
	use Notifiable;
    //
    protected $table = 'domain';
    protected $fillable = [
        'domain_name', 'domain_description', 'parent_domain_id'
    ];

    public function userDomain()
    {
        return $this->hasMany('App\Model\User_Domain','domain_id');
    }
}
