<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimetableProcessStatus extends Model
{
    protected $table = 'timetable_process_statuses';
    protected $fillable=['timetables_id','total_data','total_process','status_process','start_time','end_time','current_data_process','remarks'];

    public function timetable(){
        return $this->belongsTo('App\Model\Timetable','timetables_id','timetables_id');
  }
}
