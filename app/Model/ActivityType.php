<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ActivityType extends Model
{
    protected $table = 'activity_types';
    protected $fillable=['activity_type_name','activity_type_description','isActive'];
}
