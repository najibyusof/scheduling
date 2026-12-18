<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Suitability extends Model
{
    protected $table = 'suitability';
    protected $fillable=['name','description','isActive'];

    public function suitability(){
        return $this->hasMany('App\Model\Suitability','suitabilities_id','id');
    }
}
