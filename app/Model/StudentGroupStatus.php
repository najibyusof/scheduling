<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StudentGroupStatus extends Model
{
    protected $table = 'student_group_statuses';
    protected $fillable=['group_status_code','group_status_name'];
}
