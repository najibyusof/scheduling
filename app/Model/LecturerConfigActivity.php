<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LecturerConfigActivity extends Model
{
    protected $table = 'lecturer_config_activities';
    protected $fillable = ['lecturer_configs_id', 'class_activity_id'];

    public function config()
    {
        return $this->belongsTo('App\Model\LecturerConfig', 'lecturer_configs_id', 'lecturer_configs_id');
    }
}
