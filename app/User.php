<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;
    use HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'users';
    protected $primaryKey = 'users_id';
    protected $appends = ['encrypt_id'];
    public $incrementing = false;


    protected $fillable = [
        'users_id','name', 'username', 'email', 'pwd', 'shortname','role_id','campus_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'pwd', 'remember_token',
    ];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->users_id) ;
	}

    public function getAuthPassword()
    {
        return $this->pwd;
    }

    public function userDomain()
    {
        return $this->hasMany('App\Model\User_Domain','users_id','users_id');
    }

    public function role()
    {
        return $this->belongsTo('Spatie\Permission\Models\Role');
    }

    public function classlecturer()
    {
        return $this->belongsTo('App\Model\ClassLecturer','users_id','users_id');
    }

    public function campus()
    {
        return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function campussession()
    {
        return $this->belongsTo('App\Model\Campus','current_campus','id');
    }

    public function rolesession()
    {
        return $this->belongsTo('Spatie\Permission\Models\Role','current_role','id');
    }

    public function userrole()
    {
        return $this->hasmany('App\Model\UserRole','users_id','users_id');
    }

}
