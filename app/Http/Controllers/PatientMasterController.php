<?php

namespace App\Http\Controllers;

use App\ActivityMaster;
use App\GroupMaster;
use App\ModeratorMaster;
use App\PatientActivity;
use App\PatientGroup;
use App\PatientMaster;
use App\PatientMeetingRoster;
use App\PatientModerator;
use App\PatientTopic;
use App\StateMaster;
use App\TopicMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use DB;

class PatientMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = PatientMaster::with(['getGroupMaster', 'getTopicMaster', 'getActivityMaster'])->where('patient_masters.status', '!=', '2')
                ->select('patient_masters.*', DB::raw('CONCAT(firstname," ",lastname) as name'), DB::raw('CONCAT(month,"/",day,"/",year) as DOB'));

            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('patient_masters.id desc');
            }

            return DataTables::of($data)

                ->addColumn('action', function ($data) {

                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';


                    $action_buttion = '<p class="' . $status_color . '">' . $status . '</p><div class="text-nowrap btn-action text-center"><a  data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.patient-master.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.patient-master.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash " ></i></a></div>';

                    return $action_buttion;
                })


                /*:- edit column -:*/
                ->editColumn('name', function ($data) {
                    return $data->name . '<p><span class="list-all"><small class="text-nowrap"><b>Patient Code : RTZ</b>' . ($data->id ?? '') . '</small>
                    </span></p>';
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
                        return ' <span class="list-all">' . $activity->name . '</span>';
                    })->implode(', ');
                })
                ->editColumn('DOB', function ($data) {
                    $new_date = ordinalSuffix($data->day) . ' ' . date("F", mktime(0, 0, 0, $data->month, 10));
                    return ' <p class="text-nowrap">' . $new_date . '</p>';
                })
                ->editColumn('created_at', function ($data) {
                    $created_at = date('jS M Y', strtotime($data->created_at));
                    return ' <p class="text-nowrap">' . $created_at . '</p>';
                })

                ->rawColumns(['name', 'action', 'group', 'topic', 'activity', 'status', 'DOB', 'created_at'])


                ->filter(function ($query) use ($request) {

                    if ($request->has('name')) {
                        if (!empty($request->input('name'))) {
                            $keyword = $request->input('name');
                            $sql = "CONCAT(firstname,' ', lastname)  like ?";
                            $query->whereRaw($sql, ["%{$keyword}%"]);
                        }
                    }

                    /**:- group search -:**/
                    $query->where(function ($query) use ($request) {
                        if ($request->has('group')) {
                            if (!empty($request->input('group'))) {
                                $query->whereHas('getGroupMaster', function ($q) use ($request) {
                                    $q->where('group_masters.id', $request->input('group'));
                                });
                                /*$query->orWhereHas('getGroupMaster', function ($q) use ($request) {
                                    $q->where('group_masters.id', $request->input('group'));
                                });*/
                            }
                        }
                        if ($request->has('topic')) {
                            if (!empty($request->input('topic'))) {
                                $query->whereHas('getTopicMaster', function ($q) use ($request) {
                                    $q->where('topic_masters.id', $request->input('topic'));
                                });
                                /*$query->orWhereHas('getTopicMaster', function ($q) use ($request) {
                                    $q->where('topic_masters.id', $request->input('topic'));
                                });*/
                            }
                        }
                        if ($request->has('activity')) {
                            if (!empty($request->input('activity'))) {
                                $query->whereHas('getActivityMaster', function ($q) use ($request) {
                                    $q->where('activity_masters.id', $request->input('activity'));
                                });
                                /*$query->orWhereHas('getActivityMaster', function ($q) use ($request) {
                                    $q->where('activity_masters.id', $request->input('activity'));
                                });*/
                            }
                        }
                    });
                })

                ->addIndexColumn()
                ->make(true);
        }
        $groupMaster = GroupMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $topicMaster = TopicMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $activityMaster = ActivityMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        return view('admin.patient-master.list', compact('groupMaster', 'topicMaster', 'activityMaster'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $stateMaster = StateMaster::where('country_id', 231)->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $groupMaster = GroupMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $topicMaster = TopicMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $activityMaster = ActivityMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $moderatorMaster = ModeratorMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();

        $monthList = getMonth();
        $dayList = getDay();
        $yearList = getYear();

        return view('admin.patient-master.PatientMaster', compact('stateMaster', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'monthList', 'dayList', 'yearList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        # validation
        $this->customValidation($request);

        $data = $request->except('_token', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'password', 'cpassword', 'display_password_checkbox');

        // dd($request->all(), $data);
        /*if ($request->has('password')) {
            if (!empty($request->input('password'))) {
                $data['password'] = bcrypt($request->input('password'));
            }
        }*/
        $data['firstname'] = trim($data['firstname']);
        $data['lastname'] = trim($data['lastname']);


        $patient = PatientMaster::create($data);

        $datetime = \Carbon\Carbon::now();

        if ($request->has('groupMaster')) {
            $group_id = $request->input('groupMaster');
            if (count($group_id) > 0) {
                $group_id = array_filter($group_id);
                foreach ($group_id as $key => $value) {
                    PatientGroup::create([
                        'patient_id' => $patient->id,
                        'group_id' => $value,
                        'datetime' => $datetime
                    ]);
                }
            }
        }

        if ($request->has('topicMaster')) {
            $topic_id = $request->input('topicMaster');
            if (count($topic_id) > 0) {
                $topic_id = array_filter($topic_id);
                foreach ($topic_id as $key => $value) {
                    PatientTopic::create([
                        'patient_id' => $patient->id,
                        'topic_id' => $value,
                        'datetime' => $datetime
                    ]);
                }
            }
        }
        if ($request->has('activityMaster')) {
            $activity_id = $request->input('activityMaster');
            if (count($activity_id) > 0) {
                $activity_id = array_filter($activity_id);
                foreach ($activity_id as $key => $value) {
                    PatientActivity::create([
                        'patient_id' => $patient->id,
                        'activity_id' => $value,
                        'datetime' => $datetime
                    ]);
                }
            }
        }

        /*if ($request->has('moderatorMaster')) {
            $moderator_id = $request->input('moderatorMaster');
            PatientModerator::create([
                'patient_id' => $patient->id,
                'moderator_id' => $moderator_id,
                'datetime' => $datetime
            ]);
        }*/


        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.patient-master.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\GroupMaster  $patientMaster
     * @return \Illuminate\Http\Response
     */
    public function show(PatientMaster $patientMaster)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\patientMaster  $patientMaster
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $stateMaster = StateMaster::where('country_id', 231)->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $groupMaster = GroupMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $topicMaster = TopicMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $activityMaster = ActivityMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $moderatorMaster = ModeratorMaster::where('status', '1')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $monthList = getMonth();
        $dayList = getDay();
        $yearList = getYear();

        $id = decodeC($id);
        $data = PatientMaster::findOrFail($id);


        $patient_group_id = PatientGroup::where('patient_id', $id)->get();
        if (count($patient_group_id)) {
            $data->groupMaster = $patient_group_id->pluck('group_id')->toarray();
        }

        $patient_topic_id = PatientTopic::where('patient_id', $id)->get();
        if (count($patient_topic_id)) {

            $data->topicMaster = $patient_topic_id->pluck('topic_id')->toarray();
        }

        $patient_activity_id = PatientActivity::where('patient_id', $id)->get();
        if (count($patient_activity_id)) {
            $data->activityMaster = $patient_activity_id->pluck('activity_id')->toarray();
        }

        /*$patient_moderator_id = PatientModerator::where('patient_id', $id)->first();
        if (!is_null($patient_moderator_id)) {
            $data->moderatorMaster = $patient_moderator_id->moderator_id;
        }*/

        return view('admin.patient-master.PatientMaster', compact('data', 'stateMaster', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'monthList', 'dayList', 'yearList'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PatientMaster  $PateintMaster
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $id = decodeC($id);

        #validation
        $this->customValidation($request, $id);
        $form_inputs = $request->except('_token', '_method', 'groupMaster', 'topicMaster', 'activityMaster', 'moderatorMaster', 'password', 'cpassword', 'display_password_checkbox');


        /*if ($request->has('password')) {
            if (!empty($request->input('password'))) {
                $form_inputs['password'] = bcrypt($request->input('password'));
            }
        }*/

        $update_data = PatientMaster::where('id', $id)->update($form_inputs);


        $datetime = \Carbon\Carbon::now();

        PatientGroup::where('patient_id', $id)->delete();
        if ($request->has('groupMaster')) {
            $group_id = $request->input('groupMaster');
            if (count($group_id) > 0) {
                $group_id = array_filter($group_id);
                foreach ($group_id as $key => $value) {
                    PatientGroup::create([
                        'patient_id' => $id,
                        'group_id' => $value,
                        'datetime' => $datetime
                    ]);
                }
            }
        }

        PatientTopic::where('patient_id', $id)->delete();
        if ($request->has('topicMaster')) {
            $topic_id = $request->input('topicMaster');
            if (count($topic_id) > 0) {
                $topic_id = array_filter($topic_id);
                foreach ($topic_id as $key => $value) {
                    PatientTopic::create([
                        'patient_id' => $id,
                        'topic_id' => $value,
                        'datetime' => $datetime
                    ]);
                }
            }
        }

        PatientActivity::where('patient_id', $id)->delete();
        if ($request->has('activityMaster')) {
            $activity_id = $request->input('activityMaster');
            if (count($activity_id) > 0) {
                $activity_id = array_filter($activity_id);
                foreach ($activity_id as $key => $value) {
                    PatientActivity::create([
                        'patient_id' => $id,
                        'activity_id' => $value,
                        'datetime' => $datetime
                    ]);
                }
            }
        }

        /*if ($request->has('moderatorMaster')) {
            $moderator_id = $request->input('moderatorMaster');
            PatientModerator::where('patient_id', $id)->update(['moderator_id' => $moderator_id]);
        }*/

        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.patient-master.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PatientMaster  $patientMaster
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $delete_data = PatientMaster::findOrFail(decodeC($id));
        //deleteImage('', $delete_data->pic);
        PatientGroup::where('patient_id', $delete_data->id)->delete();
        PatientActivity::where('patient_id', $delete_data->id)->delete();
        PatientTopic::where('patient_id', $delete_data->id)->delete();
        PatientMeetingRoster::where('patient_id', $delete_data->id)->delete();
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

    // public function getMonth()
    // {
    //     $month = [];
    //     for ($i = 0; $i < 12; $i++) {
    //         $time = strtotime(sprintf('%d months', $i));
    //         $label = date('F', $time);
    //         $value = date('n', $time);
    //         $month[$value] = $label;
    //     }
    //     return $month;
    // }

    // public function getDay()
    // {
    //     $day = [];
    //     for ($i = 1; $i <= 31; $i++) {
    //         $day[$i] = $i;
    //     }
    //     return $day;
    // }

    // public function getYear()
    // {
    //     $year = [];
    //     for ($i = date("Y"); $i >= 1900; $i--) {
    //         $year[$i] = $i;
    //     }
    //     return $year;
    // }

    public function customValidation($request, $id = null)
    {

        $password_rule = '';
        $cpassword_rule = '';
        $phone_rule = '';
        $groupMaster_rule = '';
        $zipcode_rule = '';
        $email_rule = '';

        /* if ($id) {
            $password = $request->input('password');
            if (!is_null($password)) {
                $password_rule = 'min:6';
                $cpassword_rule = 'same:password';
            }
        } else {
            $password_rule = 'required|min:6';
            $cpassword_rule = 'required|same:password';
        }*/


        if ($request->has('phone')) {
            if (!empty($request->input('phone'))) {
                $phone_rule =  'regex:/^\d{3}\-\d{3}\-\d{4}$/';
            }
        }
        if ($request->has('zip')) {
            if (!empty($request->input('zip'))) {
                $zipcode_rule =  'regex:/^([0-9\s\-\+\(\)]*)$/|min:5|max:6';
            }
        }
        if ($request->has('email')) {
            if (!empty($request->input('email'))) {
                $email_rule  =  'email|unique:patient_masters,email,' . $id;
            }
        }


        $groupMaster = $request->input('groupMaster');
        $topicMaster = $request->input('topicMaster');
        $activityMaster = $request->input('activityMaster');

        if (empty($groupMaster) && empty($topicMaster) && empty($activityMaster)) {
            $groupMaster_rule = 'required';
        }

        //  dd($request->all(), $zipcode_rule);

        $rules = [
            'firstname' => 'required|max:255',
            'lastname' => 'required|regex:/^[a-zA-Z]+$/u|max:1',
            // 'password' => $password_rule,
            // 'cpassword' =>  $cpassword_rule,
            'phone' => $phone_rule,
            'email' => $email_rule,

            // 'year' => 'required',
            'month' => 'required',
            'day' => 'required',

            // 'groupMaster' => $groupMaster_rule,
            // 'topicMaster' => 'required',
            // 'activityMaster' => 'required',
            // 'moderatorMaster' => 'required',

            'zip' => $zipcode_rule,


            'status' => 'required',
        ];


        $message = [
            'firstname.required' => 'A first name is required.',
            'lastname.required' => 'A last name is required.',
            'lastname.regex' => 'A last name should be only one character.',
            'lastname.max' => 'The last name may not be greater than 1 character.',
            'cpassword.required' => 'A confirm password is required.',
            'cpassword.same' => 'Please check confirm password should be same as password.',

            'groupMaster.required' => 'Please select at least one group or one topic or one activity.',
            // 'topicMaster.required' => 'A topic is required.',
            // 'activityMaster.required' => 'A activity is required.',
            // 'moderatorMaster.required' => 'A moderator is required.',

            // 'zip.required' => 'A zip is required',

            // 'status.required' => 'A patient status is required.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
