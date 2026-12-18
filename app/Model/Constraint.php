<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Constraint extends Model
{
    protected $table = 'constraint';
    protected $primaryKey = 'constraint_id';
    protected $fillable=['constraint_name','constraint_description','constraint_function_name','constraint_type_id'];

    public function constraintType(){
    	return $this->belongsTo('App\Model\ConstraintType');
    }
}
