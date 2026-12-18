<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\AcademicSession;

class LecturerWeek extends Model
{
    protected $table = 'lecturer_week';
    public $dates = ['lecturer_week_start_date','lecturer_week_end_date'];

    public function academicsession(){
    	return $this->belongsTo(AcademicSession::class,'academic_session_id','id');
    }
}
