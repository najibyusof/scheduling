<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserStaging extends Model
{
    protected $table = 'users_staging';
    protected $fillable=['id','name','username','email','shortname','grade','role','campus_code'];
}
