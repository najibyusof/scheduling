<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class studyMode extends Model
{
    //
    protected $table = 'study_modes';
    protected $fillable=['study_mode_code','study_mode_name','isActive'];
}
