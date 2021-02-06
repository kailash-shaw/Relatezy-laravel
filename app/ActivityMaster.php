<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ActivityMaster extends Model
{
    //
    protected $guarded = [];
    public function getCategory()
    {
        return $this->belongsTo('App\ActivityMaster', 'parent_id', 'id');
    }
}
