<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Patern extends Model
{
    protected $table = 'paterns';
    protected $fillable=['name','description','isActive'];
}
