<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
   protected $table = 'status';
   protected $fillable=['status_name','status_description','isActive'];
}
