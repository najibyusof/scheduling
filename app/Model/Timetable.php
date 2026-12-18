<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $table = "timetables";
    protected $primaryKey = 'timetables_id';
    protected $appends = ['encrypt_id'];
    public $incrementing = false;
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    protected $fillable=['name','description','academicsession_id','campus_id','faculty_id','start_date','end_date','slotspace','randomtime','randomday','randomspace','publish_status','created_by'];
    // protected $fillable=['name','description','academicsession_id','timeslot_id','timetabletype','start_date','end_date','timetabletype','faculty_id','program_id','study_plan_id','slotspace','randomtime','randomday','randomspace','created_by'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->timetables_id);    
	}

    public function creater(){
    	return $this->belongsTo('App\User','created_by','id');
    }

    public function academicsession(){
        return $this->belongsTo('App\Model\AcademicSession','academicsession_id','id');
    }

    public function campus(){
        return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function faculty(){
        return $this->belongsTo('App\Model\Zone','faculty_id','id');
    }

    public function timetablecourse(){
        return $this->hasMany('App\Model\TimetableCourse','timetables_id','timetable_id');
    }

    public function timetabledetail(){
        return $this->hasMany('App\Model\TimetableDetail','timetables_id','timetables_id');
    }
}
