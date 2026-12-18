<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public $table ='courses';
    protected $fillable=['name','description','isActive'];
}
