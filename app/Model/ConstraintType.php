<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ConstraintType extends Model
{
    protected $table = 'constraint_type';
    protected $fillable=['constraint_type_name','constraint_type_description','isActive'];
}
