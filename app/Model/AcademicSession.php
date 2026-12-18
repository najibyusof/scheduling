<?php

namespace App\Model;

use App\Model\AcademicSessionGroup;
use App\Model\LecturerWeek;
use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    protected $table = 'academic_session';
    public $dates = ['start_date','end_date'];
   	protected $fillable=['academic_session_name','academic_session_description','start_date','end_date','isActive'];

    public function academicsessiongroup(){
        return $this->belongsTo(AcademicSessionGroup::class,'academic_session_group_id','id');
    }

    public function lecturerweeks(){
    	return $this->hasMany(LecturerWeek::class,'academic_session_id','id');
    }
}
