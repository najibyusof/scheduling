<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ClassesConstraints extends Model
{
    protected $table = 'classes_constraints';
    protected $fillable = [
        'class_id',
        'prefer_start_time',
        'prefer_end_time',
        'prefer_day',
        'prefer_room',
        'block_slot',
        'same_day',
        'priority',
    ];

    public function class()
    {
        return $this->belongsTo('App\Model\Class_', 'class_id', 'id');
    }
}
