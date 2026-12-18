<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExaminationDetails extends Model
{
    protected $table = 'examination_details';
    protected $casts = [
        'slot_date' => 'date',
    ];
    protected $fillable = ['examinations_id','examination_course_id','slot_date','day_id','slot_id','room_id','subject_id','subject_exam_papers_id','created_by','updated_by','approved_by','rejected_by','approve_date','reject_date','approve_notes','reject_reason'];

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
    }

    public function paper(){
    	return $this->belongsTo('App\Model\SubjectExamPaper','subject_exam_papers_id','id');
    }

    public function exam(){
    	return $this->belongsTo('App\Model\Examination','examinations_id','examinations_id');
    }

    public function slot(){
    	return $this->belongsTo('App\Model\ExamTimeSlotDetail','slot_id','id');
    }

    public function course(){
        return $this->belongsTo('App\Model\ExaminationCourse','examination_course_id','examination_course_id');
    }
}
