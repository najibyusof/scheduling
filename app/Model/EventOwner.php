<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class EventOwner extends Model
{
    protected $table = 'event_owner';
    protected $fillable=['event_owner_name','event_owner_description','isActive'];
}
