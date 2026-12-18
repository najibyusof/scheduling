<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TemplateHeader extends Model
{
    protected $table = 'template_headers';
    protected $fillable=['name','description','timeslot_id','isActive'];

    public function timeslot(){
    	return $this->belongsTo('App\Model\TimeSlot','timeslot_id','id');
    }
}
