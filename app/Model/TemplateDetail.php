<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TemplateDetail extends Model
{
    protected $table = 'template_details';
    protected $fillable=['template_header_id','day_id','slot_id','room_id'];

    public function templateheader(){
    	return $this->belongsTo('App\Model\TemplateHeader','template_header_id','id');
    }

    public function room(){
    	return $this->belongsTo('App\Model\Room','room_id','id');
    }

    public function calendarDay(){
    	return $this->belongsTo('App\Model\CalendarDay','day_id','id');
    }

    public function slot(){
        return $this->belongsTo('App\Model\Slot','slot_id','id');
    }
}
