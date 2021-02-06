<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TopicMaster extends Model
{
    //
    protected $guarded = [];
    public function getCategory()
    {
        return $this->belongsTo('App\TopicMaster', 'parent_id', 'id');
    }
}
