<?php

namespace App\Model;

use App\Model\State;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    //
    public $table ='country';
    public $primaryKey ='id';
    protected $fillable =['country_code','country_name','country_description'];

    public function states()
    {
    	return $this->hasMany(State::class,'state_id','id');
    }


}
