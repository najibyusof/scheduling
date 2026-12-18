<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ApprovalRole extends Model
{
   protected $table = 'approval_role';
   protected $fillable=['approval_role_name','approval_role_description','isActive'];
}
