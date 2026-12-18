<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimetableAudit extends Model
{
    protected $table = 'timetable_audits';
    protected $fillable=['timetable_courses_id','validation_types_id','remark','isConflict'];

    public function timecourse(){
    	return $this->belongsTo('App\Model\TimetableCourse','timetable_courses_id','id');
    }

    public function validationtype(){
    	return $this->belongsTo('App\Model\ValidationType','validation_types_id','id');
    }
}
