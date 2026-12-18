<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ClassActivity extends Model
{
    protected $table = 'class_activities';
    protected $fillable=['code','name','description','isActive'];
}
