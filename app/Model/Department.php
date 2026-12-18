<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';
    protected $fillable=['code','name','description','campus_id','isActive'];

    public function campus(){
    	return $this->belongsTo('App\Model\Campus','campus_id','id');
    }
}
