<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExamSlotWeekend extends Model
{
    protected $table = 'exam_slot_weekends';
    protected $fillable =['exam_time_slot_id','weekend_id'];
}
