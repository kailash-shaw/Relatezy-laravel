<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;



class AdminMaster extends Authenticatable
{
    use Notifiable;
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */

    protected $fillable = ['name', 'email', 'password', 'phone_number',  'last_signedin_date', 'updated_at', 'created_at'];
    protected $hidden = ['password'];
}
