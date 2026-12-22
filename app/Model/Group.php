<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Group extends Model
{
    protected $table = 'group';
    protected $appends = ['encrypt_id','update_permission','delete_permission'];
    protected $fillable=['campus_id','faculty_id','subject_id','study_mode_id','group_status_id','group_name','group_description','capacity','isActive', 'role_id', 'user_campus_id', 'user_faculty_id'];

    public function getEncryptIdAttribute() {
        return encrypt($this->id);
    }
    public function getUpdatePermissionAttribute() {
        if (!Auth::user() || !Auth::user()->rolesession) {
            return false;
        }
        try {
            return Auth::user()->rolesession->hasPermissionTo('update-group');
        } catch (\Throwable $e) {
            return false;
        }
    }
    public function getDeletePermissionAttribute() {
        if (!Auth::user() || !Auth::user()->rolesession) {
            return false;
        }
        try {
            return Auth::user()->rolesession->hasPermissionTo('delete-group');
        } catch (\Throwable $e) {
            return false;
        }
    }
    public function subject(){
        return $this->belongsTo('App\Model\Subject','subject_id','id');
    }

    public function faculty(){
        return $this->belongsTo('App\Model\Zone','faculty_id','id');
    }

    public function studymode(){
        return $this->belongsTo('App\Model\studyMode','study_mode_id','id');
    }

    public function groupstatus(){
        return $this->belongsTo('App\Model\StudentGroupStatus','group_status_id','id');
    }
    public function campus(){
        return $this->belongsTo('App\Model\Campus','campus_id','id');
    }
    public function role(){
        return $this->belongsTo('Spatie\Permission\Models\Role','role_id','id');
    }
    public function usercampus(){
        return $this->belongsTo('App\Model\Campus','user_campus_id','id');
    }
    public function userfaculty(){
        return $this->belongsTo('App\Model\Zone','user_faculty_id','id');
    }

    public function programgroup(){
        return $this->hasmany('App\Model\GroupProgram','group_id','id');
    }

    public function classgroup(){
        return $this->hasMany('App\Model\ClassStudentGroup','group_id','id');
    }

}
