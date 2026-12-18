<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Program extends Model
{
	protected $table = 'program';
    protected $appends = ['encrypt_id','update_permission','delete_permission'];
    protected $fillable=['faculty_id','program_code','program_name','program_description','isActive'];

    public function getEncryptIdAttribute() {
        return encrypt($this->id);
    }

    public $modules = 'program';
    public function getUpdatePermissionAttribute() {
        return Auth::user()->rolesession->hasPermissionTo('update-'.$this->modules);
    }
    public function getDeletePermissionAttribute() {
        return Auth::user()->rolesession->hasPermissionTo('delete-'.$this->modules);
    }

    public function studyplan()
    {
    	return $this->hasMany('App\Model\StudyPlan','program_id','id');
    }

	public function programgroup(){
		return $this->hasMany('App\Model\GroupProgram','program_id','id');
	}

	public function faculty(){
    	return $this->belongsTo('App\Model\Zone','faculty_id','id');
    }
}
