<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Subject extends Model
{
    protected $table = 'subject';
    protected $appends = ['encrypt_id','update_permission','delete_permission'];
    protected $fillable=['faculty_id','subject_code','subject_name','subject_description','facetoface','nonfacetoface','over_recess_hour','morning_slot_only','afternoon_slot_only','isActive'];

    public function getEncryptIdAttribute() {
        return encrypt($this->id);
    }

    public $modules = 'subject';
    public function getUpdatePermissionAttribute() {
        if (!Auth::user() || !Auth::user()->rolesession) {
            return false;
        }
        try {
            return Auth::user()->rolesession->hasPermissionTo('update-'.$this->modules);
        } catch (\Throwable $e) {
            return false;
        }
    }
    public function getDeletePermissionAttribute() {
        if (!Auth::user() || !Auth::user()->rolesession) {
            return false;
        }
        try {
            return Auth::user()->rolesession->hasPermissionTo('delete-'.$this->modules);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function faculty(){
    	return $this->belongsTo('App\Model\Zone','faculty_id','id');
    }

    public function subjectlecturer(){
    	return $this->hasMany('App\Model\SubjectLecturer', 'subject_id');
    }
}
