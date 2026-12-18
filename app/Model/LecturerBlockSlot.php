<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LecturerBlockSlot extends Model
{
    protected $table = 'lecturer_block_slots';
    public $incrementing = false;
    protected $primaryKey = 'lecturer_block_slots_id';
    protected $fillable=['lecturer_configs_id','day_id','start_time','end_time','allday'];

    public function lecturerconfig(){
    	return $this->belongsTo('App\Model\LecturerConfig','lecturer_configs_id','lecturer_configs_id');
    }

    public function tday(){
    	return $this->belongsTo('App\Model\CalendarDay','day_id','id');
    }
}
