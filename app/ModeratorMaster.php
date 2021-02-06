<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;




class ModeratorMaster  extends Authenticatable
{
    use Notifiable;
    //
    protected $guarded = [];
    protected $hidden = ['password'];
}
