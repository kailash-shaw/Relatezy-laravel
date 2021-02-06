<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MeetingRoster extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function getModeratorMaster()
    {
        //return $this->belongsToMany('App\ModeratorMaster', 'meeting_rosters', 'moderator_id', 'group_id');

        return $this->belongsTo('App\ModeratorMaster', 'moderator_id', 'id');
    }


    public function getGroupMaster()
    {
        return $this->belongsToMany('App\GroupMaster', 'meeting_groups', 'meeting_id', 'group_id');
    }
    public function getTopicMaster()
    {
        return $this->belongsToMany('App\TopicMaster', 'meeting_topics', 'meeting_id', 'topic_id');
    }
    public function getActivityMaster()
    {
        return $this->belongsToMany('App\ActivityMaster', 'meeting_activities', 'meeting_id', 'activity_id');
    }
}
