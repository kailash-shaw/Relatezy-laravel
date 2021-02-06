<?php


namespace App\Http\ViewComposers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use App\MeetingRoster;
use DB;

class PatientMeetingCountComposer
{


    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {

        $data = 0;
        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');


        if (Auth::guard('patient')->check()) {
            $patient_id = Auth::guard('patient')->user()->id;
            $data = MeetingRoster::with(['getModeratorMaster', 'getGroupMaster', 'getTopicMaster', 'getActivityMaster'])
                ->leftJoin('patient_meeting_rosters', function ($join) use ($patient_id) {
                    $join->on('patient_meeting_rosters.meeting_roster_id', '=', 'meeting_rosters.id')
                        ->where('patient_meeting_rosters.patient_id', $patient_id);
                })
                ->where('meeting_rosters.status', 1)
                ->whereNotNull('meeting_rosters.joinURL')

                //->where('meeting_rosters.moderator_id', $mod_id)
                ->where('meeting_rosters.call_status', '!=', 1)
                //->whereRaw("meeting_rosters.datetime   >= '$dateTime '")
                ->whereDate('meeting_rosters.datetime', date('Y-m-d'))

                ->select(
                    'meeting_rosters.*',
                    DB::raw('date(meeting_rosters.datetime) AS eventDate'),
                    DB::raw('time(meeting_rosters.datetime) AS eventTime'),
                    // DB::raw('if( NOW()  >=  meeting_rosters.datetime  ,"1","0" ) AS diff')
                    DB::raw("(CASE WHEN '$dateTime'  >=  meeting_rosters.datetime  THEN 2 WHEN  meeting_rosters.datetime   >= '$dateTime'   THEN 1 ELSE 0 END ) AS diff")
                )->orderByRaw('CASE WHEN diff < 0 THEN 1 ELSE 0 END, diff, eventDate desc,eventTime asc');

            /**:- group search -:**/
            $data->where(function ($query) {
                $patient_id = Auth::guard('patient')->user()->id;


                $gr_ids = [];
                $groupMaster = DB::table('group_masters')
                    ->join('patient_groups', function ($join) use ($patient_id) {
                        $join->on('patient_groups.group_id', '=', 'group_masters.id')
                            ->where('patient_groups.patient_id', $patient_id);
                    })
                    ->where('group_masters.status', '1')
                    ->select('group_masters.id')
                    ->get();
                if (count($groupMaster) > 0) {
                    $gr_ids = $groupMaster->pluck('id')->toArray();
                }
                $query->orWhereHas('getGroupMaster', function ($q) use ($gr_ids) {
                    $q->whereIn('group_masters.id', $gr_ids);
                });

                $topic_ids = [];
                $topicMaster = DB::table('topic_masters')
                    ->join('patient_topics', function ($join) use ($patient_id) {
                        $join->on('patient_topics.topic_id', '=', 'topic_masters.id')
                            ->where('patient_topics.patient_id', $patient_id);
                    })
                    ->where('topic_masters.status', '1')
                    ->select('topic_masters.id')

                    ->get();
                if (count($topicMaster) > 0) {
                    $topic_ids = $topicMaster->pluck('id')->toArray();
                }

                $query->orWhereHas('getTopicMaster', function ($q) use ($topic_ids) {
                    $q->whereIn('topic_masters.id', $topic_ids);
                });

                $activity_ids = [];
                $activityMaster = DB::table('activity_masters')
                    ->join('patient_activities', function ($join) use ($patient_id) {
                        $join->on('patient_activities.activity_id', '=', 'activity_masters.id')
                            ->where('patient_activities.patient_id', $patient_id);
                    })
                    ->where('activity_masters.status', '1')
                    ->select('activity_masters.id')
                    ->get();
                if (count($activityMaster) > 0) {
                    $activity_ids = $activityMaster->pluck('id')->toArray();
                }

                $query->orWhereHas('getActivityMaster', function ($q) use ($activity_ids) {
                    $q->whereIn('activity_masters.id', $activity_ids);
                });


                $query->orWhere(function ($q) use ($patient_id) {
                    $dateTime = date('Y-m-d H:i:s');
                    $patient_meeting_rosters = [];
                    $groupMaster = DB::table('meeting_rosters')
                        ->join('patient_meeting_rosters', function ($join) use ($patient_id) {
                            $join->on('patient_meeting_rosters.meeting_roster_id', '=', 'meeting_rosters.id')
                                ->where('patient_meeting_rosters.patient_id', $patient_id);
                        })

                        ->where('meeting_rosters.call_status', '!=', 1)
                        //->whereRaw("meeting_rosters.datetime   >= '$dateTime '")
                        ->whereDate('meeting_rosters.datetime', date('Y-m-d'))
                        ->where('meeting_rosters.status', '1')
                        ->select('meeting_rosters.id')
                        ->get();
                    if (count($groupMaster) > 0) {
                        $patient_meeting_rosters = $groupMaster->pluck('id')->toArray();
                    }
                    $q->whereIn('meeting_rosters.id', $patient_meeting_rosters);
                });
            });
            /*  $data->orWhere(function ($query) {
                $patient_id = Auth::guard('patient')->user()->id;

                $patient_meeting_rosters = [];
                $groupMaster = DB::table('meeting_rosters')
                    ->join('patient_meeting_rosters', function ($join) use ($patient_id) {
                        $join->on('patient_meeting_rosters.meeting_roster_id', '=', 'meeting_rosters.id')
                            ->where('patient_meeting_rosters.patient_id', $patient_id);
                    })
                    ->where('meeting_rosters.status', '1')
                    ->select('meeting_rosters.id')
                    ->get();
                if (count($groupMaster) > 0) {
                    $patient_meeting_rosters = $groupMaster->pluck('id')->toArray();
                }
                $query->whereIn('meeting_rosters.id', $patient_meeting_rosters);
            });*/
            // dd($data->get());
            $data = $data->count();
        }

        $view->with('meetingCount', $data);
    }
}
