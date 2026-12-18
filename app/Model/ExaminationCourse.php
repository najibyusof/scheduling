<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExaminationCourse extends Model
{
    protected $table = 'examination_courses';
    protected $primaryKey = 'examination_course_id';
    public $incrementing = false;
    protected $casts = [
        'prefer_date' => 'date',
    ];
    protected $fillable = ['examinations_id','subject_id','subject_exam_papers_id','priority','prefer_start_time','prefer_date','prefer_room','status','reason','invigilator'];

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
    }

    public function paper(){
    	return $this->belongsTo('App\Model\SubjectExamPaper','subject_exam_papers_id','id');
    }

    public function exam(){
    	return $this->belongsTo('App\Model\Examination','examinations_id','examinations_id');
    }

    public function room(){
        return $this->belongsTo('App\Model\Room','prefer_room','id');
    }
}
