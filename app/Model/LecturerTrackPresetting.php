<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LecturerTrackPresetting extends Model
{
    protected $table = 'lecturer_track_presetting';
    protected $fillable=['lecturer_track_presetting_code','lecturer_track_presetting_name'];
    public $primaryKey ='id';
}
