<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $table = 'holiday';
    protected $fillable=['holiday_name','holiday_description','isActive'];

    public function getHoliday()
    {
    	return $this->hasMany('App\Model\CalendarHoliday');
    }

}
