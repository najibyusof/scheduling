<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ProgramStaging extends Model
{
    protected $table = 'program_staging';
    protected $fillable=['faculty_code','program_code','program_name','program_description'];
}
