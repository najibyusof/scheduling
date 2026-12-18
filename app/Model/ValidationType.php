<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ValidationType extends Model
{
    protected $table = 'validation_types';
    protected $fillable = ['name','description'];
}
