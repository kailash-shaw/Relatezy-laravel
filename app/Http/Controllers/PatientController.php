<?php

namespace App\Http\Controllers;

use App\ActivityMaster;
use App\AdminMaster;
use App\ContentManager;
use App\GroupMaster;
use App\MeetingRoster;
use App\PatientActivity;
use App\PatientGroup;
use App\PatientMaster;
use App\PatientMeetingRoster;
use App\PatientTopic;
use App\StateMaster;
use App\TopicMaster;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use DB;


class PatientController extends Controller
{

    public function index()
    {
        return redirect()->route('signup');
    }
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $rules = [
                'firstname' => 'required|max:255',
                'lastname' => 'required|regex:/^[a-zA-Z]+$/u|max:1',
                'month' => 'required',
                'day' => 'required'
            ];
            $message = [
                'firstname.required' => 'A first name is required.',
                'lastname.required' => 'A last name is required.',
                'lastname.regex' => 'A last name should be only one character.',
                'lastname.max' => 'The last name may not be greater than 1 character.',
            ];
            Validator::make($request->all(), $rules, $message)->validate();

            $credentials = $request->only('firstname', 'lastname', 'day', 'month');
            $credentials['status'] = 1;

            if ($request->has('code')) {
                $code = $request->input('code');
                if (!empty($code)) {
                    $code = strtolower($code);
                    if (strstr($code, 'rtz')) {
                        $code = str_replace('rtz', '', $code);
                        // dd($code);
                        $credentials['id'] = $code;
                    } else {
                        $request->session()->flash('code', true);
                        $request->session()->flash('day_val', $credentials['day']);
                        $request->session()->flash('alert-danger', 'Regisration code is invalid.');
                        return redirect()->route('signin')->withInput();
                    }
                }
            }

            $patient = PatientMaster::where($credentials)->get();

            if (count($patient) > 0) {
                if (count($patient) == 1) {
                    $patient = $patient->first();
                } else {
                    // dd('cookie', $request->cookie('CookieSignupValue'));
                    $cookei_val = $request->cookie('CookieSignupValue');
                    if (!is_null($cookei_val)) {
                        $credentials['id'] = decodeC($cookei_val);
                        $patient = PatientMaster::where($credentials)->get()->first();
                        if (is_null($patient)) {
                            $request->session()->flash('alert-danger', 'Please enter correct login information.');
                            return redirect()->route('signin')->withInput();
                        }
                    } else {
                        $request->session()->flash('code', true);
                        $request->session()->flash('day_val', $credentials['day']);
                        $request->session()->flash('alert-danger', 'Please enter your regisration code.');
                        return redirect()->route('signin')->withInput();
                    }
                }
                // dd($credentials, $patient, $patient->id);
                Auth::guard('patient')->loginUsingId($patient->id);

                return redirect()->route('home')
                    ->withCookie(Cookie::make('CookieSignupValue', encodeC($patient->id), 2629746));
            } else {
                if ($request->has('code')) {
                    $request->session()->flash('code', true);
                }
                $request->session()->flash('day_val', $credentials['day']);
                $request->session()->flash('alert-danger', 'Please enter correct login information.');
                return redirect()->route('signin')->withInput();
            }
            //dd($request->all());
        }

        $monthList = getMonth();
        $dayList = getDay();

        $data = [];
        if ($request->hasCookie('CookieSignupValue')) {
            $user_id = decodeC($request->cookie('CookieSignupValue'));
            $data = PatientMaster::find($user_id);
            if (!is_null($data)) {
                $request->session()->flash('day_val', $data->day);
            }
        } else {
            return redirect()->route('signup');
        }
        $admin = AdminMaster::findOrFail(1);
        return view('patient.login', compact('monthList', 'dayList', 'data', 'admin'));
    }


    public function signup(Request $request)
    {
        if ($request->isMethod('post')) {
            $rules = [
                'firstname' => 'required|max:255',
                'lastname' => 'required|regex:/^[a-zA-Z]+$/u|max:1',
                'month' => 'required',
                'day' => 'required'
            ];
            $message = [
                'firstname.required' => 'A first name is required.',
                'lastname.required' => 'A last name is required.',
                'lastname.regex' => 'A last name should be only one character.',
                'lastname.max' => 'The last name may not be greater than 1 character.',
            ];
            Validator::make($request->all(), $rules, $message)->validate();

            $user_data = $request->only('firstname', 'lastname', 'day', 'month');

            $user_data['status'] = 1;

            $user_data['firstname'] = trim($user_data['firstname']);
            $user_data['lastname'] = trim($user_data['lastname']);

            /************************** */

            if ($request->has('code')) {
                $code = $request->input('code');
                if (!empty($code)) {
                    $code = strtolower($code);
                    if (strstr($code, 'rtz')) {
                        $code = str_replace('rtz', '', $code);
                        $user_data['id'] = $code;
                        $patient = PatientMaster::where($user_data)->get();
                        if (count($patient) > 0) {
                            $patient = $patient->first();
                            Auth::guard('patient')->loginUsingId($patient->id);
                            return redirect()->route('home')
                                ->withCookie(Cookie::make('CookieSignupValue', encodeC($patient->id), 2629746));
                        } else {
                            $request->session()->flash('code', true);
                            $request->session()->flash('day_val', $user_data['day']);
                            $request->session()->flash('alert-danger', 'Please enter correct login information.');
                            return redirect()->route('signup')->withInput();
                        }
                    } else {
                        $request->session()->flash('code', true);
                        $request->session()->flash('day_val', $user_data['day']);
                        $request->session()->flash('alert-danger', 'Regisration code is invalid.');
                        return redirect()->route('signup')->withInput();
                    }
                }
            }

            $patient = PatientMaster::where($user_data)->get();
            if (count($patient) > 0) {
                $request->session()->flash('code', true);
                $request->session()->flash('day_val', $user_data['day']);
                $request->session()->flash('alert-danger', 'Please enter your regisration code.');
                return redirect()->route('signup')->withInput();
            } else {
                if ($request->has('code')) {
                    $request->session()->flash('code', true);
                }
                $user = PatientMaster::create($user_data);

                $request->session()->flash('alert-success', 'Your registration successfully. Now you able to login.');

                Auth::guard('patient')->loginUsingId($user->id);
                return redirect()->route('home')
                    ->withCookie(Cookie::make('CookieSignupValue', encodeC($user->id), 2629746));
            }

            /************************** */
        }
        //dd($request->hasCookie('CookieSignupValue'), decodeC($request->cookie('CookieSignupValue')));
        if ($request->hasCookie('CookieSignupValue')) {
            return  redirect('signin');
        } else {
            $monthList = getMonth();
            $dayList = getDay();

            $admin = AdminMaster::findOrFail(1);
            return view('patient.signup', compact('monthList', 'dayList', 'admin'));
        }
    }

    public function getDateByMonth(Request $request)
    {
        $month_val = $request->input('month_val');
        if (!is_null($month_val)) {
            // $days = cal_days_in_month(CAL_GREGORIAN, $month_val, date('Y'));
            $days =  date('t', mktime(0, 0, 0, $month_val, 1, date('Y')));

            // dd($days);
            $dayList = getDay($days);
            if (count($dayList) > 0) {
                echo '<option value="">Select date</option>';
                foreach ($dayList as $date) {
                    echo '<option value="' . $date . '">' . $date . '</option>';
                }
            } else {
                echo '<option value="">Date not available</option>';
            }
        }
    }

    public function profile(Request $request)
    {
        if ($request->isMethod('post')) {
            $phone_rule = '';
            $zipcode_rule = '';
            $email_rule = '';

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
                    $id = Auth::guard('patient')->user()->id;
                    $email_rule  =  'email|unique:patient_masters,email,' . $id;
                }
            }

            $rules = [
                'firstname' => 'required|max:255',
                'lastname' => 'required|regex:/^[a-zA-Z]+$/u|max:1',
                'phone' => $phone_rule,
                'email' => $email_rule,
                'month' => 'required',
                'day' => 'required',
                'zip' => $zipcode_rule
            ];


            $message = [
                'firstname.required' => 'A first name is required.',
                'lastname.required' => 'A last name is required.',
                'lastname.regex' => 'A last name should be only one character.',
                'lastname.max' => 'The last name may not be greater than 1 character.'
            ];

            Validator::make($request->all(), $rules, $message)->validate();

            $form_inputs = $request->except('_token', '_method');
            $id = Auth::guard('patient')->user()->id;
            $update_data = PatientMaster::where('id', $id)->update($form_inputs);

            $request->session()->flash('alert-success', 'You\'ve updated your profile successfully.');
            return back();
        }

        $stateMaster = StateMaster::where('country_id', 231)->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $userData = Auth::guard('patient')->user();
        $monthList = getMonth();
        $dateList = getDay();
        $yearList = getYear();

        // dd($dateList);
        return view('patient.profile', compact('userData', 'stateMaster', 'monthList', 'dateList', 'yearList'));
    }

    public function home()
    {
        return view('patient.home');
    }

    public function groups()
    {
        $patient_id = Auth::guard('patient')->user()->id;
        $fav = [];
        $fav['groupMaster'] = DB::table('group_masters')
            ->leftJoin('patient_groups', function ($join) use ($patient_id) {
                $join->on('patient_groups.group_id', '=', 'group_masters.id')
                    ->where('patient_groups.patient_id', $patient_id);
            })
            // ->leftJoin('patient_groups', 'patient_groups.group_id', '=', 'group_masters.id')
            ->where('group_masters.status', '1')
            ->select('group_masters.*', 'patient_groups.group_id as cheked')
            ->orderByRaw('case when cheked is null then 1 else 0 end, cheked,
                          case when group_masters.ordering is null then 1 else 0 end,
                          group_masters.ordering,
                          group_masters.name asc, group_masters.id desc')
            ->get();
        return view('patient.groups', compact('fav'));
    }

    public function topics()
    {
        $patient_id = Auth::guard('patient')->user()->id;
        $fav = [];
        $fav['topicMaster'] = DB::table('topic_masters')
            ->leftJoin('patient_topics', function ($join) use ($patient_id) {
                $join->on('patient_topics.topic_id', '=', 'topic_masters.id')
                    ->where('patient_topics.patient_id', $patient_id);
            })
            ->where('topic_masters.status', '1')
            ->select('topic_masters.*', 'patient_topics.topic_id as cheked')

            ->orderByRaw('case when cheked is null then 1 else 0 end, cheked,
                          case when topic_masters.ordering is null then 1 else 0 end,
                          topic_masters.ordering,
                          topic_masters.name asc, topic_masters.id desc')
            ->get();


        return view('patient.topics', compact('fav'));
    }

    public function activity()
    {
        $patient_id = Auth::guard('patient')->user()->id;
        $fav = [];

        $fav['activityMaster'] = DB::table('activity_masters')
            ->leftJoin('patient_activities', function ($join) use ($patient_id) {
                $join->on('patient_activities.activity_id', '=', 'activity_masters.id')
                    ->where('patient_activities.patient_id', $patient_id);
            })
            ->where('activity_masters.status', '1')
            ->select('activity_masters.*', 'patient_activities.activity_id as cheked')

            ->orderByRaw('case when cheked is null then 1 else 0 end, cheked,
                          case when activity_masters.ordering is null then 1 else 0 end,
                          activity_masters.ordering,
                          activity_masters.name asc, activity_masters.id desc')
            ->get();
        return view('patient.activity', compact('fav'));
    }

    public function favorite(Request $request)
    {
        $patient_id = Auth::guard('patient')->user()->id;

        if ($request->isMethod('post')) {
            // dd($request->all());
            $id = decodeC($request->input('id'));
            $type = decodeC($request->input('type'));
            $val = $request->input('val');
            $datetime = \Carbon\Carbon::now();
            //$patient_id = Auth::guard('patient')->user()->id;



            if ($val == 1) {
                if ($type == 'PatientGroup') {
                    PatientGroup::create([
                        'patient_id' => $patient_id,
                        'group_id' => $id,
                        'datetime' => $datetime
                    ]);
                }

                if ($type == 'PatientActivity') {
                    // dd($id, $type, $val, $patient_id);

                    PatientActivity::create([
                        'patient_id' => $patient_id,
                        'activity_id' => $id,
                        'datetime' => $datetime
                    ]);
                }
                if ($type == 'PatientTopic') {
                    PatientTopic::create([
                        'patient_id' => $patient_id,
                        'topic_id' => $id,
                        'datetime' => $datetime
                    ]);
                }
            } else {
                if ($type == 'PatientGroup') {
                    //dd('val 0', $id, $type, $val, $patient_id);
                    $k = PatientGroup::where([
                        'patient_id' => $patient_id,
                        'group_id' => $id
                    ])->delete();
                }
                if ($type == 'PatientActivity') {
                    //dd('not ', $id, $type, $val, $patient_id);
                    PatientActivity::where([
                        'patient_id' => $patient_id,
                        'activity_id' => $id

                    ])->delete();
                }
                if ($type == 'PatientTopic') {
                    PatientTopic::where([
                        'patient_id' => $patient_id,
                        'topic_id' => $id
                    ])->delete();
                }
            }

            return response()->json([
                'status' => 1,
                'message' => 'Added successfully.'
            ]);
        }

        $fav = [];
        $fav['groupMaster'] = DB::table('group_masters')
            ->leftJoin('patient_groups', function ($join) use ($patient_id) {
                $join->on('patient_groups.group_id', '=', 'group_masters.id')
                    ->where('patient_groups.patient_id', $patient_id);
            })
            // ->leftJoin('patient_groups', 'patient_groups.group_id', '=', 'group_masters.id')
            ->where('group_masters.status', '1')
            ->select('group_masters.*', 'patient_groups.group_id as cheked')
            ->orderByRaw('case when cheked is null then 1 else 0 end, cheked,
                          case when group_masters.ordering is null then 1 else 0 end,
                          group_masters.ordering,
                          group_masters.name asc, group_masters.id desc')
            ->get();

        //dd($fav['groupMaster']);

        $fav['topicMaster'] = DB::table('topic_masters')
            ->leftJoin('patient_topics', function ($join) use ($patient_id) {
                $join->on('patient_topics.topic_id', '=', 'topic_masters.id')
                    ->where('patient_topics.patient_id', $patient_id);
            })
            ->where('topic_masters.status', '1')
            ->select('topic_masters.*', 'patient_topics.topic_id as cheked')

            ->orderByRaw('case when cheked is null then 1 else 0 end, cheked,
                          case when topic_masters.ordering is null then 1 else 0 end,
                          topic_masters.ordering,
                          topic_masters.name asc, topic_masters.id desc')
            ->get();

        $fav['activityMaster'] = DB::table('activity_masters')
            ->leftJoin('patient_activities', function ($join) use ($patient_id) {
                $join->on('patient_activities.activity_id', '=', 'activity_masters.id')
                    ->where('patient_activities.patient_id', $patient_id);
            })
            ->where('activity_masters.status', '1')
            ->select('activity_masters.*', 'patient_activities.activity_id as cheked')

            ->orderByRaw('case when cheked is null then 1 else 0 end, cheked,
                          case when activity_masters.ordering is null then 1 else 0 end,
                          activity_masters.ordering,
                          activity_masters.name asc, activity_masters.id desc')
            ->get();

        return view('patient.favorite', compact('fav'));
    }

    public function details($id)
    {
        $patient_id = Auth::guard('patient')->user()->id;
        $mod_id = decodeC($id);
        $data = MeetingRoster::with(['getModeratorMaster', 'getGroupMaster', 'getTopicMaster', 'getActivityMaster'])
            ->where('meeting_rosters.status', 1)
            ->where('meeting_rosters.id', $mod_id)
            ->select('meeting_rosters.*')
            ->get()->first();

        return view('patient.details', compact('data'));
    }

    public function meetings(Request $request)
    {
        $patient_id = Auth::guard('patient')->user()->id;
        // dd($patient_id);
        // dd($request->all());
        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');

        $data = MeetingRoster::with(['getModeratorMaster', 'getGroupMaster', 'getTopicMaster', 'getActivityMaster'])

            ->leftJoin('patient_meeting_rosters', function ($join) use ($patient_id) {
                $join->on('patient_meeting_rosters.meeting_roster_id', '=', 'meeting_rosters.id')
                    ->where('patient_meeting_rosters.patient_id', $patient_id);
            })
            ->where('meeting_rosters.call_status', '!=', 1)

            // ->whereRaw(' CURDATE()   < meeting_rosters.datetime ')
            //->whereRaw("meeting_rosters.datetime   >= ' $dateTime '")
            ->whereDate('meeting_rosters.datetime', '>=', $date)
            ->select(
                'meeting_rosters.*',
                'patient_meeting_rosters.meeting_roster_id',
                DB::raw('date(meeting_rosters.datetime) AS eventDate'),
                DB::raw('time(meeting_rosters.datetime) AS eventTime'),
                // DB::raw('if( NOW()  >=  meeting_rosters.datetime  ,"1","0" ) AS diff')
                DB::raw("(CASE WHEN  ' $dateTime '  >=  meeting_rosters.datetime  THEN 2 
                               WHEN  meeting_rosters.datetime   >=' $dateTime ' THEN 1
                               WHEN  meeting_rosters.datetime   > ' $date' THEN 3 ELSE 0 END ) AS diff")

            )
            ->orderByRaw('CASE WHEN diff < 0 THEN 1 ELSE 0 END, eventDate asc, diff,   eventTime desc');


        if ($request->has('date')) {
            if (!empty($request->input('date'))) {

                // dd($request->input('date'));
                $start_date = date('Y-m-d', strtotime($request->input('date')));
                //$end_date = date('Y-m-d', strtotime($request->input('date')));
                // dd($start_date);
                $data->whereDate('datetime', '=', $start_date);
                // $data->whereDate('datetime', '<=', $end_date);
            }
        }

        /**:- group search -:**/
        //dd($request->all());
        $data->where(function ($query) use ($request) {
            $patient_id = Auth::guard('patient')->user()->id;

            if ($request->has('groupMaster')) {
                $groupMaster = array_filter($request->input('groupMaster'));

                if (!empty($groupMaster)) {
                    $query->orWhereHas('getGroupMaster', function ($q) use ($groupMaster) {
                        $q->whereIn('group_masters.id', $groupMaster);
                    });
                }
            }
            if ($request->has('topicMaster')) {
                $topicMaster = array_filter($request->input('topicMaster'));
                if (!empty($topicMaster)) {
                    $query->orWhereHas('getTopicMaster', function ($q) use ($topicMaster) {
                        $q->whereIn('topic_masters.id', $topicMaster);
                    });
                }
            }

            if ($request->has('activityMaster')) {
                $topicMaster = array_filter($request->input('activityMaster'));
                if (!empty($topicMaster)) {
                    $query->orWhereHas('getActivityMaster', function ($q) use ($topicMaster) {
                        $q->whereIn('activity_masters.id', $topicMaster);
                    });
                }
            }
        });
        $data = $data->get();
        // dd($data);
        /***all */
        $groupMaster = GroupMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get();
        if (count($groupMaster) > 0) {
            $groupMaster = $groupMaster->pluck('name', 'id')->toArray();
        }

        $topicMaster = TopicMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get();
        if (count($topicMaster) > 0) {
            $topicMaster = $topicMaster->pluck('name', 'id')->toArray();
        }

        $activityMaster = ActivityMaster::where('status', '1')
            ->orderByRaw('case when ordering is null then 1 else 0 end, ordering, name asc, id desc')
            ->select('id', 'name')->get();
        if (count($activityMaster)) {
            $activityMaster = $activityMaster->pluck('name', 'id')->toArray();
        }

        /**pateint specific**/
        $gr_ids = [];
        $pGroupMaster = DB::table('group_masters')
            ->join('patient_groups', function ($join) use ($patient_id) {
                $join->on('patient_groups.group_id', '=', 'group_masters.id')
                    ->where('patient_groups.patient_id', $patient_id);
            })
            ->where('group_masters.status', '1')
            ->select('group_masters.id')
            ->get();
        if (count($pGroupMaster) > 0) {
            $gr_ids = $pGroupMaster->pluck('id')->toArray();
        }
        $topic_ids = [];
        $pTopicMaster = DB::table('topic_masters')
            ->join('patient_topics', function ($join) use ($patient_id) {
                $join->on('patient_topics.topic_id', '=', 'topic_masters.id')
                    ->where('patient_topics.patient_id', $patient_id);
            })
            ->where('topic_masters.status', '1')
            ->select('topic_masters.id')

            ->get();
        if (count($pTopicMaster) > 0) {
            $topic_ids = $pTopicMaster->pluck('id')->toArray();
        }

        $activity_ids = [];
        $pActivityMaster = DB::table('activity_masters')
            ->join('patient_activities', function ($join) use ($patient_id) {
                $join->on('patient_activities.activity_id', '=', 'activity_masters.id')
                    ->where('patient_activities.patient_id', $patient_id);
            })
            ->where('activity_masters.status', '1')
            ->select('activity_masters.id')
            ->get();
        if (count($pActivityMaster) > 0) {
            $activity_ids = $pActivityMaster->pluck('id')->toArray();
        }


        return view('patient.meetings', compact('data', 'groupMaster', 'topicMaster', 'activityMaster', 'gr_ids', 'topic_ids', 'activity_ids'));
    }

    public function myMeetings()
    {

        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');


        $patient_id = Auth::guard('patient')->user()->id;

        $data = MeetingRoster::with(['getModeratorMaster', 'getGroupMaster', 'getTopicMaster', 'getActivityMaster'])

            ->leftJoin('patient_meeting_rosters', function ($join) use ($patient_id) {
                $join->on('patient_meeting_rosters.meeting_roster_id', '=', 'meeting_rosters.id')
                    ->where('patient_meeting_rosters.patient_id', $patient_id);
            })
            //->where('meeting_rosters.status', 1)

            //->whereRaw("meeting_rosters.datetime   >= '$dateTime '")
            // ->whereRaw(' CURDATE()   < meeting_rosters.datetime ')
            //->whereDate('meeting_rosters.datetime', date('Y-m-d'))

            ->where('meeting_rosters.call_status', '!=', 1)
            //->whereDate('meeting_rosters.datetime', '=', $date)

            // ->whereRaw("meeting_rosters.datetime   >= '$dateTime '")
            ->whereDate('meeting_rosters.datetime', date('Y-m-d'))


            ->select(
                'meeting_rosters.*',
                'patient_meeting_rosters.meeting_roster_id',
                DB::raw('date(meeting_rosters.datetime) AS eventDate'),
                DB::raw('time(meeting_rosters.datetime) AS eventTime'),
                // DB::raw('if( NOW()  >=  meeting_rosters.datetime  ,"1","0" ) AS diff')
                DB::raw("(CASE WHEN  '$dateTime '  >=  meeting_rosters.datetime  THEN 2 
                               WHEN  meeting_rosters.datetime   >= '$dateTime ' THEN 1
                               WHEN  meeting_rosters.datetime   > '$date' THEN 3 ELSE 0 END ) AS diff")

            )
            ->orderByRaw('CASE WHEN diff < 0 THEN 1 ELSE 0 END, diff, eventDate asc,  eventTime desc');

        // )->orderByRaw('CASE WHEN diff < 0 THEN 1 ELSE 0 END, diff, eventDate desc,eventTime asc');
        // case when meeting_roster_id is null then 1 else 0 end, meeting_roster_id,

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
        });
        $data->orWhere(function ($query) use ($dateTime) {
            $patient_id = Auth::guard('patient')->user()->id;

            $gr_ids = [];
            $groupMaster = DB::table('meeting_rosters')
                ->join('patient_meeting_rosters', function ($join) use ($patient_id) {
                    $join->on('patient_meeting_rosters.meeting_roster_id', '=', 'meeting_rosters.id')
                        ->where('patient_meeting_rosters.patient_id', $patient_id);
                })

                //->whereRaw("meeting_rosters.datetime   >= '$dateTime '")
                ->where('meeting_rosters.call_status', '!=', 1)
                ->whereDate('meeting_rosters.datetime', date('Y-m-d'))
                ->where('meeting_rosters.status', '1')
                ->select('meeting_rosters.id')
                ->get();
            if (count($groupMaster) > 0) {
                $gr_ids = $groupMaster->pluck('id')->toArray();
            }
            $query->whereIn('patient_meeting_rosters.meeting_roster_id', $gr_ids);
        });
        $data = $data->get();
        return view('patient.my-meetings', compact('data'));
    }

    public function interestedMeetings(Request $request)
    {
        $patient_id = Auth::guard('patient')->user()->id;

        if ($request->isMethod('post')) {
            $id = decodeC($request->input('id'));
            $type = decodeC($request->input('type'));
            $val = $request->input('val');
            if ($val == 1) {
                if ($type == 'PatientMeetingRoaster') {
                    PatientMeetingRoster::create([
                        'patient_id' => $patient_id,
                        'meeting_roster_id' => $id
                    ]);
                }
            } else {
                if ($type == 'PatientMeetingRoaster') {
                    $k = PatientMeetingRoster::where([
                        'patient_id' => $patient_id,
                        'meeting_roster_id' => $id
                    ])->delete();
                }
            }

            return response()->json([
                'status' => 1,
                'message' => 'Added successfully.'
            ]);
        }
    }

    public function helps()
    {
        $conetnt = ContentManager::where('title', 'helps')->get();
        if (count($conetnt) > 0) {
            $conetnt = $conetnt->first();
        }
        return view('patient.helps', compact('conetnt'));
    }

    public function termCondition()
    {

        $conetnt = ContentManager::where('title', 'term-condition')->get();
        if (count($conetnt) > 0) {
            $conetnt = $conetnt->first();
        }
        return view('patient.term-condition', compact('conetnt'));
    }

    public function privacyPolicy()
    {
        $conetnt = ContentManager::where('title', 'privacy-policy')->get();
        if (count($conetnt) > 0) {
            $conetnt = $conetnt->first();
        }
        return view('patient.privacy-polyc', compact('conetnt'));

        // return view('patient.helps');
    }

    public function logout(Request $request)
    {
        // Cookie::forget('CookieSignupValue');
        Auth::guard('patient')->logout();
        $request->session()->flash('alert-success', 'You have successfully logged out.');
        return  redirect()->route('signin');
    }
}
