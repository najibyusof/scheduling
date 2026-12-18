<?php

namespace App\Model;

use App\Model\Country;
use App\Model\Campus;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    //
    public $table ='state';
    public $primaryKey ='id';
    protected $fillable =['state_code','state_name','state_description'];
    public $incrementing = false;

    public function country()
    {
    	return $this->belongsTo(Country::class,'country_id','id');
    }

    public function campus(){
    	return $this->hasMany(Campus::class,'state_id','id');
    }
}
