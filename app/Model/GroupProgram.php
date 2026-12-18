<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class GroupProgram extends Model
{
    protected $table = 'group_programs';
    protected $fillable=['group_id','program_id','isActive'];

    public function group(){
        return $this->belongsTo('App\Model\Group','group_id','id');
    }

    public function program(){
        return $this->belongsTo('App\Model\Program','program_id','id');
    }
}
