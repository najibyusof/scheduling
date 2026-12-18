<?php

namespace App\Model;

use App\Model\AcademicSessionGroup;
use App\Model\LecturerWeek;
use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    protected $table = 'academic_session';
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
   	protected $fillable=['academic_session_name','academic_session_description','start_date','end_date','isActive'];

    public function academicsessiongroup(){
        return $this->belongsTo(AcademicSessionGroup::class,'academic_session_group_id','id');
    }

    public function lecturerweeks(){
    	return $this->hasMany(LecturerWeek::class,'academic_session_id','id');
    }
}
