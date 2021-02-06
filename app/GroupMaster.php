<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GroupMaster extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];


    public function getCategory()
    {
        return $this->belongsTo('App\GroupMaster', 'parent_id', 'id');
    }
}
