<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ZoneCampus extends Model
{
    protected $table = 'zone_campuses';
    protected $fillable=['campus_id','zone_id'];

    public function campus(){
    	return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function zone(){
    	return $this->belongsTo('App\Model\Zone','zone_id','id');
    }
}
