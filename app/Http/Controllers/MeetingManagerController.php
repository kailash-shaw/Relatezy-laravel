<?php

namespace App\Http\Controllers;

use App\ActivityMaster;
use App\GroupMaster;
use App\MeetingActivity;
use App\MeetingGroup;
use App\MeetingRoster;
use App\MeetingTopic;
use App\ModeratorMaster;
use App\PatientMaster;
use App\TopicMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use DB;


class MeetingManagerController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = MeetingRoster::with(['getModeratorMaster', 'getGroupMaster', 'getTopicMaster', 'getActivityMaster'])->where('meeting_rosters.status', '!=', '2')->select('meeting_rosters.*');

            $order = $request->input('order');
            if (is_null($order)) {
                $data->orderByRaw('meeting_rosters.id desc');
            }

            return DataTables::of($data)
                /*:- add column -:*/
                ->addColumn('action', function ($data) {

                    //$status = $data->status == '1' ? 'Active' : 'Inactive';

                    /* $status = '';
                    $status_color = 'text-center text-success';
                    if ($data->status == 0) {
                        $status = 'Cancelled';
                        $status_color = 'text-center text-danger';
                    } elseif ($data->status == 1) {
                        if ($data->call_status == 1) {
                            $status = 'Complete';
                        } else {
                            $status = 'Active';
                        }
                    }
                    $status = '<p class="' . $status_color . '">' . $status . '</p>';
                    */
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.meeting-manager.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete"  data-href="' . route('admin.meeting-manager.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })


                ->addColumn('moderator', function ($data) {
                    return ' <span class="list-all">' . $data->getModeratorMaster->name . '</span>';
                })
                ->addColumn('group', function ($data) {
                    return $data->getGroupMaster->map(function ($group) {
                        return ' <span class="list-all">' . $group->name . '</span>';
                    })->implode(', ');
                })
                ->addColumn('topic', function ($data) {
                    return $data->getTopicMaster->map(function ($topic) {
                        return ' <span class="list-all">' . $topic->name . '</span>';
                    })->implode(', ');
                })
                ->addColumn('activity', function ($data) {
                    return $data->getActivityMaster->map(function ($activity) {
                        return ' <span class="list-all">' . $activity->name ?? 'N/A' . '</span>';
                    })->implode(', ');
                })

                // ->editColumn('status', function ($data) {
                //     $status = $data->status == '1' ? 'Active' : 'Inactive';
                //     $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                //     return  ' <p class="' . $status_color . '">' . $status . '</p>';
                // })
                ->editColumn('datetime', function ($data) {

                    if (!is_null($data->datetime)) {
                        $newDateTime = date('m/d/Y h:i A', strtotime($data->datetime));
                        $data->datetime =  $newDateTime;
                    }

                    $status = '';
                    $text_color = 'text-center text-success';
                    if ($data->status == 0) {
                        $status = 'Cancelled';
                        $text_color = 'text-center text-danger';
                    } elseif ($data->status == 1) {
                        if ($data->call_status == 0) {
                            $status = 'Pending';
                            $text_color = 'text-center text-primary';
                        } elseif ($data->call_status == 1) {
                            $status = 'Ended';
                        } elseif ($data->call_status == 2) {
                            $status = 'Meeting link generated';
                            $text_color = 'text-center text-info';
                        } elseif ($data->call_status == 3) {
                            $status = 'Meeting link regenerated';
                            $text_color = 'text-center text-warning';
                        }
                    }


                    // return ' <p class="text-nowrap">' . $data->datetime . '</p>';
                    return ' <p class="text-nowrap">' . $data->datetime . '</p><p><span class="list-all"><small class="text-nowrap">Status : <strong><span class="' . $text_color . '"> ' . $status . '</span></strong></small>
                    </span></p>';
                })
                ->rawColumns(['title', 'action', 'status', 'moderator', 'status', 'group', 'topic', 'activity', 'datetime'])
                /* ->filterColumn('datetime', function ($query, $keyword) {
                    $query->whereRaw("DATE_FORMAT(datetime,'%m/%d/%Y %r') like ?", ["%$keyword%"]);
                })
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })*/

                ->filter(function ($query) use ($request) {
                    // dd('15', request()->has('meetingDateFrom'));
                    if ($request->has('title')) {
                        if (!empty($request->input('title'))) {
                            $keyword = $request->input('title');
                            $sql = "title  like ?";
                            $query->whereRaw($sql, ["%{$keyword}%"]);
                        }
                    }

                    if ($request->has('meetingDateFrom')) {
                        if (!empty($request->input('meetingDateFrom'))) {
                            // $keyword = date('Y-m-d H:i:s', strtotime($request->input('meetingDateFrom')));
                            $keyword = date('Y-m-d', strtotime($request->input('meetingDateFrom')));


                            $query->whereDate('datetime', '>=', $keyword);
                        }
                    }
                    if ($request->has('meetingDateTo')) {
                        if (!empty($request->input('meetingDateTo'))) {
                            // $keyword = date('Y-m-d H:i:s', strtotime($request->input('meetingDateFrom')));

                            $keyword = date('Y-m-d', strtotime($request->input('meetingDateTo')));
                            $query->whereDate('datetime', '<=', $keyword);
                        }
                    }

                    if ($request->has('moderator')) {
                        if (!empty($request->input('moderator'))) {
                            $query->whereHas('getModeratorMaster', function ($q) use ($request) {
                                $q->where('moderator_masters.id', $request->input('moderator'));
                            });
                        }
                    }
                    /**:- group search -:**/
                    $query->where(function ($query) use ($request) {
                        if ($request->has('group')) {
                            if (!empty($request->input('group'))) {
                                $query->orWhereHas('getGroupMaster', function ($q) use ($request) {
                                    $q->where('group_masters.id', $request->input('group'));
                                });
                            }
                        }
                        if ($request->has('topic')) {
                            if (!empty($request->input('topic'))) {
                                $query->orWhereHas('getTopicMaster', function ($q) use ($request) {
                                    $q->where('topic_masters.id', $request->input('topic'));
                                });
                            }
                        }

                        if ($request->has('activity')) {
                            if (!empty($request->input('activity'))) {
                                $query->orWhereHas('getActivityMaster', function ($q) use ($request) {
                                    $q->where('activity_masters.id', $request->input('activity'));
                                });
                            }
                        }
                    });
                    /* if ($request->has('group')) {
                        if (!empty($request->input('group'))) {
                            $query->whereHas('getGroupMaster', function ($q) use ($request) {
                                $q->where('group_masters.id', $request->input('group'));
                            });
                        }
                    }
                    if ($request->has('topic')) {
                        if (!empty($request->input('topic'))) {
                            $query->whereHas('getTopicMaster', function ($q) use ($request) {
                                $q->where('topic_masters.id', $request->input('topic'));
                            });
                        }
                    }

                    if ($request->has('activity')) {
                        if (!empty($request->input('activity'))) {
                            $query->whereHas('getActivityMaster', function ($q) use ($request) {
                                $q->where('activity_masters.id', $request->input('activity'));
                            });
                        }
                    } */
                })

                ->addIndexColumn()
                ->make(true);
        }

        $moderatorMaster = ModeratorMaster::where('status', '1')
            ->orderBy('name', 'asc')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $groupMaster = GroupMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $topicMaster = TopicMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $activityMaster = ActivityMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get()->pluck('name', 'id')->toArray();

        return view('admin.meeting-manager.list', compact('moderatorMaster', 'groupMaster', 'topicMaster', 'activityMaster'));
    }



    public function create(Request $request)
    {

        /*if (!$request->session()->has('accessToken')) {
            return redirect()->to($this->ringCentral->getAuthUrl());
        }*/

        $moderatorMaster = ModeratorMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $groupMaster = GroupMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $topicMaster = TopicMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $activityMaster = ActivityMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();

        return view('admin.meeting-manager.MeetingManager', compact('groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster'));
    }


    public function store(Request $request)
    {


        # validation
        $this->customValidation($request);

        $data = $request->except('_token', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'date', 'time');

        $data['description'] = htmlentities($data['description']);

        $date = $request->input('date');
        $time = $request->input('time');
        $datetime = $date . ' ' . $time;

        $data['datetime'] = date('Y-m-d H:i:s', strtotime($datetime));

        /**:-Checking current date time -:**/
        if (date('Y-m-d H:i:s') > $data['datetime']) {
            $request->session()->flash('error', 'Date and time should be greater than current time.');
            $request->session()->flash('notify', [
                'title' => 'Date and time should be greater than current time.',
                'message' => '',
                'type' => 'danger'
            ]);
            return back()->withInput();
        }
        if ($request->has('moderatorMaster')) {
            $moderator_id = $request->input('moderatorMaster');
            $data['moderator_id'] =  $moderator_id;
        }

        // $dt = date('Y-m-d', strtotime($datetime)) . "T" . date('H:i:s', strtotime($datetime)) . "Z";
        // $params = [
        //     'topic' => $data['title'],
        //     'meetingType' => 'Scheduled',
        //     'schedule' => array(
        //         'startTime' => $dt,
        //         'durationInMinutes' => 60,
        //         'timeZone' =>  array(
        //             'id' => config('ringCentral.timeZone.id')
        //         )
        //     ),
        //     'password' => 123456,
        //     'allowJoinBeforeHost' => false,
        //     'startHostVideo' => false,
        //     'startParticipantsVideo' => true

        // ];

        //$data['meeting_code'] = time();

        $meeting = MeetingRoster::create($data);


        if ($request->has('groupMaster')) {
            $group_id = $request->input('groupMaster');
            if (count($group_id) > 0) {
                $group_id = array_filter($group_id);
                foreach ($group_id as $key => $value) {
                    MeetingGroup::create([
                        'meeting_id' => $meeting->id,
                        'group_id' => $value,
                    ]);
                }
            }
        }

        if ($request->has('topicMaster')) {
            $topic_id = $request->input('topicMaster');
            if (count($topic_id) > 0) {
                $topic_id = array_filter($topic_id);
                foreach ($topic_id as $key => $value) {
                    MeetingTopic::create([
                        'meeting_id' => $meeting->id,
                        'topic_id' => $value

                    ]);
                }
            }
        }

        if ($request->has('activityMaster')) {
            $activity_id = $request->input('activityMaster');
            if (count($activity_id) > 0) {
                $activity_id = array_filter($activity_id);
                foreach ($activity_id as $key => $value) {
                    MeetingActivity::create([
                        'meeting_id' => $meeting->id,
                        'activity_id' => $value

                    ]);
                }
            }
        }

        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.meeting-manager.index');
    }


    public function show()
    {
        //
    }


    public function edit(Request $request, $id)
    {
        /*if (!$request->session()->has('accessToken')) {
            return redirect()->to($this->ringCentral->getAuthUrl());
        }*/

        $groupMaster = GroupMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $topicMaster = TopicMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $activityMaster = ActivityMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $moderatorMaster = ModeratorMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();

        $id = decodeC($id);
        $data = MeetingRoster::findOrFail($id);

        if (!is_null($data->description)) {
            $data->description = html_entity_decode($data->description);
        }

        if (!is_null($data->datetime)) {
            $data->date = date('m/d/Y', strtotime($data->datetime));
            $data->time =  date('h:i A', strtotime($data->datetime));
        }

        if (!is_null($data->moderator_id)) {
            $data->moderatorMaster = $data->moderator_id;
        }




        $patient_group_id = MeetingGroup::where('meeting_id', $id)->get();
        if (count($patient_group_id)) {
            $data->groupMaster = $patient_group_id->pluck('group_id')->toarray();
        }

        $patient_topic_id = MeetingTopic::where('meeting_id', $id)->get();
        if (count($patient_topic_id)) {
            $data->topicMaster = $patient_topic_id->pluck('topic_id')->toarray();
        }

        $patient_activity_id = MeetingActivity::where('meeting_id', $id)->get();
        if (count($patient_activity_id)) {
            $data->activityMaster = $patient_activity_id->pluck('activity_id')->toarray();
        }




        /* $meeting_group_id = MeetingGroup::where('meeting_id', $id)->first();
        if (!is_null($meeting_group_id)) {
            $data->groupMaster = $meeting_group_id->group_id;
        }

        $meeting_topic_id = MeetingTopic::where('meeting_id', $id)->first();
        if (!is_null($meeting_topic_id)) {
            $data->topicMaster = $meeting_topic_id->topic_id;
        }

        $meeting_activity_id = MeetingActivity::where('meeting_id', $id)->first();
        if (!is_null($meeting_activity_id)) {
            $data->activityMaster = $meeting_activity_id->activity_id;
        }*/

        /***:- patient details -:****/
        $patient_list = attachedPatientList($id);
        return view('admin.meeting-manager.MeetingManager', compact('data', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'patient_list'));
    }


    public function update(Request $request, $id)
    {
        $id = decodeC($id);
        #validation
        $this->customValidation($request, $id);
        $data = $request->except('_token', '_method', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'date', 'time', 'meeting_code', 'joinURL');


        $data['description'] = htmlentities($data['description']);

        // $timestamp = strtotime($data['datetime']);
        // $data['datetime'] = date('Y-m-d H:i:s', $timestamp);

        $date = $request->input('date');
        $time = $request->input('time');
        $datetime = $date . ' ' . $time;

        $data['datetime'] = date('Y-m-d H:i:s', strtotime($datetime));

        //$update_data = MeetingRoster::where('id', $id)->update($data);

        if ($request->has('moderatorMaster')) {
            $moderator_id = $request->input('moderatorMaster');
            $data['moderator_id'] =  $moderator_id;
        }
        $update_data = MeetingRoster::find($id);

        /**:-Checking current date time -:**/
        if ($data['status'] == '1' && is_null($update_data->joinURL)) {
            if (date('Y-m-d H:i:s') > $data['datetime']) {
                $request->session()->flash('error', 'Date and time should be greater than current time.');
                $request->session()->flash('notify', [
                    'title' => 'Date and time should be greater than current time.',
                    'message' => '',
                    'type' => 'danger'
                ]);
                return back()->withInput();
            }
        }
        $update_data->update($data);

        if ($request->has('moderatorMaster')) {
            $moderator_id = $request->input('moderatorMaster');
            $data['moderator_id'] =  $moderator_id;
        }


        MeetingGroup::where('meeting_id', $id)->delete();
        if ($request->has('groupMaster')) {
            $group_id = $request->input('groupMaster');
            if (count($group_id) > 0) {
                $group_id = array_filter($group_id);
                foreach ($group_id as $key => $value) {
                    MeetingGroup::create([
                        'meeting_id' => $id,
                        'group_id' => $value

                    ]);
                }
            }
        }

        MeetingTopic::where('meeting_id', $id)->delete();
        if ($request->has('topicMaster')) {
            $topic_id = $request->input('topicMaster');
            if (count($topic_id) > 0) {
                $topic_id = array_filter($topic_id);
                foreach ($topic_id as $key => $value) {
                    MeetingTopic::create([
                        'meeting_id' => $id,
                        'topic_id' => $value

                    ]);
                }
            }
        }
        MeetingActivity::where('meeting_id', $id)->delete();
        if ($request->has('activityMaster')) {
            $activity_id = $request->input('activityMaster');
            if (count($activity_id) > 0) {
                $activity_id = array_filter($activity_id);
                foreach ($activity_id as $key => $value) {
                    MeetingActivity::create([
                        'meeting_id' => $id,
                        'activity_id' => $value

                    ]);
                }
            }
        }

        /*if ($request->has('groupMaster')) {
            $group_id = $request->input('groupMaster');
            MeetingGroup::where('meeting_id', $id)->update(['group_id' => $group_id]);
        }

        if ($request->has('topicMaster')) {
            $topic_id = $request->input('topicMaster');

            MeetingTopic::where('meeting_id', $id)->update(['topic_id' => $topic_id]);
        }
        if ($request->has('activityMaster')) {
            $activity_id = $request->input('activityMaster');

            MeetingActivity::where('meeting_id', $id)->update(['activity_id' => $activity_id]);
        }*/


        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.meeting-manager.index');
    }


    public function destroy(Request $request, $id)
    {
        /*if (!$request->session()->has('accessToken')) {
            return redirect()->to($this->ringCentral->getAuthUrl());
        }*/

        $delete_data = MeetingRoster::findOrFail(decodeC($id));
        //$delete_data->status = '2';

        MeetingGroup::where('meeting_id', $delete_data->id)->delete();
        MeetingTopic::where('meeting_id', $delete_data->id)->delete();
        MeetingActivity::where('meeting_id', $delete_data->id)->delete();
        $delete_data->delete();

        $request->session()->flash('notify', [
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);

        return response()->json([
            'status' => 1,
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);
    }


    public function customValidation($request, $id = null)
    {
        $groupMaster_rule = '';
        if (!$request->has('groupMaster') && !$request->has('topicMaster') && !$request->has('activityMaster')) {
            $groupMaster_rule = 'required';
        }


        $rules = [
            'title' => 'required',
            // 'datetime' => 'required',
            'date' => 'required|date_format:n/j/Y',
            'time' => 'required|date_format:g:i A',
            //'meeting_code' => ['required', Rule::unique('meeting_rosters')->ignore($id)],
            'moderatorMaster' => 'required',
            'groupMaster' => $groupMaster_rule,
            // 'topicMaster' => 'required',
            // 'activityMaster' => 'required',
            'status' => 'required',
        ];
        $message = [
            'moderatorMaster.required' => 'A moderator is required.',
            'groupMaster.required' => 'Please select at least one group or one topic or one activity.',
            // 'topicMaster.required' => 'A topic is required.',
            // 'activityMaster.required' => 'A activity is required.',
            'status.required' => 'A patient status is required.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
