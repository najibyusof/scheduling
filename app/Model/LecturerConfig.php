<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LecturerConfig extends Model
{
    protected $table = 'lecturer_configs';
    protected $primaryKey = 'lecturer_configs_id';
    protected $appends = ['encrypt_id'];
    public $incrementing = false;
    protected $fillable=['lecturer_configs_id','lecturer_id','max_hour_day','max_hour_week','backtoback'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->lecturer_configs_id) ;
    }
    
    public function lecturer(){
    	return $this->belongsTo('App\User','lecturer_id','users_id');
    }

    public function userfaculty(){
        return $this->belongsTo('App\Model\Zone','user_faculty_id','id');
    }
}
