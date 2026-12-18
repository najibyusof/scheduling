<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectStaging extends Model
{
    protected $table = 'subject_staging';
    protected $fillable=['faculty_code','subject_code','subject_name','subject_description'];
}
