<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectAcademicSession extends Model
{
    protected $table = 'subject_academic_sessions';
    protected $fillable=['subject_id','academicsession_id','isActive'];

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
   	}

   	public function academicsession(){
        return $this->belongsTo('App\Model\AcademicSession','academicsession_id','id');
    }
}
