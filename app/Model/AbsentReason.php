<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AbsentReason extends Model
{
    protected $table = 'absent_reason';
    protected $fillable=['absent_reason_name','absent_reason_description','isActive'];
}
