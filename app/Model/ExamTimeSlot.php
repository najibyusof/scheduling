<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExamTimeSlot extends Model
{
    protected $table = 'exam_time_slots';
    protected $fillable = ['name','description','slot_count','isActive'];
}
