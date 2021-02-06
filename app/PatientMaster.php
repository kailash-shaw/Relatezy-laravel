<?php

namespace App;

use Illuminate\Database\Eloquent\Model;



use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;




class PatientMaster extends Authenticatable
{
    use Notifiable;

    protected $guarded = [];
    protected $hidden = ['password'];
    public function getGroupMaster()
    {
        return $this->belongsToMany('App\GroupMaster', 'patient_groups', 'patient_id', 'group_id');
    }
    public function getTopicMaster()
    {
        return $this->belongsToMany('App\TopicMaster', 'patient_topics', 'patient_id', 'topic_id');
    }
    public function getActivityMaster()
    {
        return $this->belongsToMany('App\ActivityMaster', 'patient_activities', 'patient_id', 'activity_id');
    }
}
