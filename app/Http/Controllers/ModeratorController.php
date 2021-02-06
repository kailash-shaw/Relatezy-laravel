<?php

namespace App\Http\Controllers;

use App\ActivityMaster;
use App\AdminMaster;
use App\GroupMaster;
use App\MeetingRoster;
use App\ModeratorMaster;
use App\PatientMaster;
use App\TopicMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use DB;
use App\Http\RingCentral\RingCentralWrapper;


class ModeratorController extends Controller
{
    private  $ringCentral = null;

    public function __construct()
    {
        $this->ringCentral = new RingCentralWrapper();
    }

    public function loginRedirect()
    {
        return redirect()->route('moderator.modLogin');
    }

    public function index()
    {
        return redirect('moderator.login');
    }
    public function dashboardRediect()
    {
        return   redirect()->route('moderator.dashboard');
    }

    public function modDashboard()
    {
        $dateTime = date('Y-m-d H:i:s');

        $data = [];

        $moderator_id = Auth::guard('moderator')->user()->id;
        $meetingRoster = MeetingRoster::where('status', '1')->where('moderator_id', $moderator_id)
            // ->whereRaw("meeting_rosters.datetime   >= '$dateTime '")
            ->where('meeting_rosters.call_status', '!=', 1)
            ->count();

        $data['meetingRoster'] = $meetingRoster;

        return  view('moderator.index', compact('data'));
    }

    public function modLogin(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->loginValidation($request);
            $credentials = $request->only('email', 'password');
            $credentials['status'] = 1;
            // $remember_me = $request->has('remember') ? true : false;
            // if (Auth::guard('moderator')->attempt($credentials, $remember_me)) {

            if (Auth::guard('moderator')->attempt($credentials)) {
                $id = Auth::guard('moderator')->user()->id;
                $adminDaster = ModeratorMaster::find($id);
                $adminDaster->last_signedin_date =  Carbon::now();
                $adminDaster->update();
                return redirect()->route('moderator.meetingList');
            } else {
                $request->session()->flash('alert-danger', 'You have entered invalid username or password.');
                return redirect('moderator/login')->withInput();
            }
        }
        return view('moderator.Auth.login');
    }

    public function loginValidation($request)
    {
        $rules = [
            'email' => ['required', 'email', 'exists:moderator_masters'],
            'password' => 'required|min:6',
        ];
        $message = [];
        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function modLogout(Request $request)
    {
        Auth::guard('moderator')->logout();

        $request->session()->flash('alert-success', 'You have successfully logged out.');
        return  redirect('moderator/login');
    }

    public function modChangePassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->passwordChnageValidate($request);

            $hashedPassword = $request->input('current_pwd');

            if (Hash::check($hashedPassword, Auth::guard('moderator')->user()->password)) {
                $user = ModeratorMaster::find(Auth::guard('moderator')->user()->id);
                $user->password = bcrypt($request->input('password'));
                $user->save();

                $request->session()->flash('notify', [
                    'title' => 'Your password has been changed successfully.',
                    'message' => '',
                    'type' => 'success'
                ]);

                $request->session()->flash('alert-success', 'Your password has been changed successfully.');
                Auth::guard('moderator')->logout();
                return redirect()->route('moderator.modLogin');
            } else {
                $request->session()->flash('alert-danger', 'Your old password not match.');
            }
            return  back()->withInput();
        }
        return view('moderator.Auth.ChangePassword');
    }

    public function passwordChnageValidate($request)
    {
        $rules = [

            'current_pwd' => 'required',
            'password' => 'required|min:6',
            'cpassword' => 'required|same:password',
        ];
        $message = [
            'current_pwd.required' => 'Please fill your current password.',
            'password.required' => 'Please fill new password.',
            'cpassword.required' => 'Please fill confirm password.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }


    public function modPasswordResetLink(Request $request)
    {
        if ($request->isMethod('post')) {
            //dd($request->all());
            $rules = [
                'email' => ['required', 'email', 'exists:moderator_masters'],
            ];
            $message = ['email.exists' => 'Please enter valid email id.'];

            Validator::make($request->all(), $rules, $message)->validate();


            // $user_data = $request->except('_token');

            $user = ModeratorMaster::where('email', $request->input('email'))->where('status', 1)->get()->first();
            if (!is_null($user)) {
                // $verified_url = url('email-verified') . "?email=" . $user->email . "&id=" . encodeC($user->id);
                $verified_url = route('moderator.modForgetPassword');

                $request->session()->put('email', $user->email);
                $request->session()->put('id', encodeC($user->id));

                $userData = [
                    'from' => env('MAIL_FROM_ADDRESS'),
                    'fromName' => env('MAIL_FROM_NAME'),
                    'to' => $user->email,
                    'toName' => $user->name,
                    'subject' => 'Reset Password',
                    'content' => [
                        'url' => $verified_url
                    ]
                ];
                sendUserMail('moderator.ForgetPasswordMail', $userData);
                $request->session()->flash('alert-success', 'Please check your email to reset password.');
                return  back();
            } else {
                $request->session()->flash('alert-danger', ' Please enter registered email id.');
                return back()->withInput();
            }
        }
        return view('moderator.Auth.PasswordRestLink');
    }

    public function modForgetPassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $rules = [
                'password' => ['required', 'min:6'],
                'cpassword' => ['required', 'same:password'],
            ];
            $message = ['cpassword.same' => 'Confirm password should be same as password.'];

            Validator::make($request->all(), $rules, $message)->validate();

            // $id = $request->input('id');
            // $email = $request->input('email');
            $id = $request->session()->get('id');
            $email = $request->session()->get('email');
            $password = $request->input('password');

            $user = ModeratorMaster::where('email', $email)
                ->where('id', decodeC($id))
                ->where('status', 1)
                ->get()->first();

            // if (!is_null($user)) {
            if (!is_null($user) && $request->session()->has('id') && $request->session()->has('email')) {
                ModeratorMaster::where('id', decodeC($id))->update(['password' => bcrypt($password)]);

                $userData = [
                    'from' => env('MAIL_FROM_ADDRESS'),
                    'fromName' => env('MAIL_FROM_NAME'),
                    'to' => $user->email,
                    'toName' => $user->name,
                    'subject' => 'Password Changed Success',
                    'content' => [
                        'message' => 'Your password changed successfully.'
                    ]
                ];
                sendUserMail('moderator.PasswordChangedMail', $userData);
                $request->session()->flash('alert-success', 'Password changed successfully.');

                $request->session()->forget('id');
                $request->session()->forget('email');
                return  redirect()->route('moderator.modLogin');
            } else {
                $request->session()->flash('alert-danger', 'You are not valid user.');
                return back()->withInput();
            }
        }

        if (!$request->session()->has('id') && !$request->session()->has('email')) {
            $request->session()->flash('alert-danger', 'You are not valid user.');
            return  redirect()->route('moderator.modLogin');
        }
        return view('moderator.Auth.ForgetPassword');
    }


    public function modProfile(Request $request)
    {
        $id = Auth::guard('moderator')->user()->id;

        if ($request->isMethod('post')) {
            //dd($request->all());

            #validation
            $this->customProfileUpdateValidation($request, $id);
            $form_inputs = $request->except('_token', '_method', 'file', 'cpassword', 'display_password_checkbox');

            $update_data = ModeratorMaster::find($id);

            $form_inputs['password'] = is_null($request->input('password')) ? $update_data->password : bcrypt($form_inputs['password']);

            if ($request->hasFile('file')) {
                $files = $request->file('file');
                // foreach($files as $key=>$image){
                $img_name = uploadMultiImages($files, 'moderator', $update_data->pic, ['thumbnail' => [100, null], 'preview' => [200, null]]);

                $update_data->pic = $img_name;

                //}
            }

            $update_data->update($form_inputs);

            $request->session()->flash('notify', [
                'title' => 'Profile updated successfully.',
                'message' => '',
                'type' => 'success'
            ]);
            return back();
        }

        $data = ModeratorMaster::findOrFail($id);
        return view('moderator.profile.profile', compact('data'));
    }

    public function customProfileUpdateValidation($request, $id = null)
    {

        $password_rule = '';
        $cpassword_rule = '';
        $phone2_rule = '';
        // dd($request->all());
        if ($id) {
            $password = $request->input('password');
            if (!is_null($password)) {
                $password_rule = 'min:6';
                $cpassword_rule = 'same:password';
            }
        } else {
            $password_rule = 'required|min:6';
            $cpassword_rule = 'required|same:password';
        }

        if ($request->has('phone2')) {
            if (!empty($request->input('phone2'))) {
                $phone2_rule = 'regex:/^\d{3}\-\d{3}\-\d{4}$/';
            }
        }
        // dd($password_rule, $cpassword_rule);

        $rules = [
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique('moderator_masters')->ignore($id)],
            'password' => $password_rule,
            'cpassword' =>  $cpassword_rule,
            'phone1' => 'regex:/^\d{3}\-\d{3}\-\d{4}$/',
            'phone2' => $phone2_rule,
            'file' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100',
        ];
        $message = [
            'name.required' => 'A  name is required',
            'email.required' => 'A valid Email is required',
            'cpassword.required' => 'A confirm password is required.',
            'cpassword.same' => 'Please check confirm password should be same as password.',
            'phone1.regex' => 'Primary phone number format should be xxx-xxx-xxxx',
            'phone2.regex' => 'Optional phone number format should be xxx-xxx-xxxx',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    /************:- end auth part-:***************/
    public function meetingList(Request $request)
    {
        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');

        $mod_id = Auth::guard('moderator')->user()->id;
        if ($request->ajax() && $request->isMethod('post')) {
            $data = MeetingRoster::with(['getModeratorMaster', 'getGroupMaster', 'getTopicMaster', 'getActivityMaster'])
                //->where('meeting_rosters.status', 1)
                ->where('meeting_rosters.moderator_id', $mod_id)
                ->whereDate('meeting_rosters.datetime', '>=', $date)
                ->select(
                    'meeting_rosters.*',
                    DB::raw('date(meeting_rosters.datetime) AS eventDate'),
                    DB::raw('time(meeting_rosters.datetime) AS eventTime'),
                    // DB::raw('if( NOW()  >= meeting_rosters.datetime ,"1","0" ) AS diff')
                    DB::raw("(CASE WHEN '$dateTime'  >=  meeting_rosters.datetime  THEN 2 
                                   WHEN  meeting_rosters.datetime   >= '$dateTime' THEN 1
                                   WHEN  meeting_rosters.datetime   > '$date' THEN 3  ELSE 0 END ) AS diff")
                );

            // WHEN  meeting_rosters.datetime   >= '$dateTime' THEN 1

            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('CASE WHEN diff < 0 THEN 1 ELSE 0 END,eventDate asc, diff, eventTime asc');
            }

            //dd($data->get()->toarray());

            return DataTables::of($data)
                /*:- add column -:*/
                ->addColumn('action', function ($data) {

                    $action = '';

                    $view = '<a data-toggle="tooltip" data-placement="top" title="View Detail" href="' . route('moderator.meetingDetils', encodeC($data->id)) . '" class="btn btn-xs btn-default text-info"><i class="fa fa-eye "></i></a>';
                    $action .= $view;

                    if ($data->status == 1 && $data->call_status != 1) {
                        if (is_null($data->joinURL)) {
                            $k1 = strtotime('-10 minutes', strtotime($data->datetime));
                            $format = (int) ((strtotime(date("Y-m-d H:i:s")) - $k1) / 60);
                            // if ($format >= 0 && $format <= 10) {
                            if ($format >= 0) {
                                $addMeetingLink = '<a data-toggle="tooltip" data-placement="top" title="Generate Meeting Link" data-href="' . route('moderator.addMeetingLink', encodeC($data->id)) . '" data-text="You want to generate meeting link." class="btn btn-xs btn-default text-warning" href="javascript:;" onclick="addMeetingLink(this)" ><i class="fa fa-link "></i></a>';
                                $action .= $addMeetingLink;
                                // $action .= '<h6>' . $format . '</h6>';
                            }
                        }
                        if (!is_null($data->joinURL)) {
                            $joinMeeting = '<a data-toggle="tooltip" data-placement="top" title="JOIN NOW" data-attendance="' . route('moderator.callAttendance', encodeC($data->id)) . '" data-href="' . $data->joinURL . '" data-text="you want to JOIN this meeting." class="btn btn-xs btn-default text-success" href="javascript:;" onclick="joinMeeting(this)"><i class="fa fa-video "></i></a>';
                            $action .= $joinMeeting;

                            $endMeeting = '<a data-toggle="tooltip" data-placement="top" title="End Meeting"  data-href="' . route('moderator.endMeeting', encodeC($data->id)) . '" class="btn btn-xs btn-default text-warning" href="javascript:;" onclick="endMeeting(this)" ><i class="fa fa-hourglass-end"></i></a>';
                            $action .= $endMeeting;

                            $regenerateMeetingLink = '<a data-toggle="tooltip" data-placement="top" title="Regenerate Meeting Link" data-href="' . route('moderator.addMeetingLink', encodeC($data->id)) . '" data-text="You want to regenerate meeting link." class="btn btn-xs btn-default text-warning" href="javascript:;" onclick="addMeetingLink(this)" ><i class="fa fa-link "></i></a>';
                            $action .= $regenerateMeetingLink;
                        }

                        $cancelMeeting = '<a data-toggle="tooltip" data-placement="top"
                            title="Cancel Meeting"  data-href="' . route('moderator.cancelMeeting', encodeC($data->id)) . '" class="btn btn-xs btn-default text-danger" href="javascript:;" onclick="cancelMeeting(this)" ><i class="fa fa-stop-circle"></i></a>';
                        $action .= $cancelMeeting;
                    }


                    $action_buttion = '<div class="text-nowrap btn-action text-center">' . $action . '</div>';

                    return $action_buttion;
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


                    //$status = $data->status == '1' ? 'Active' : 'Canceled';
                    //$text_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';


                    return ' <p class="text-nowrap">' . $data->datetime . '</p><p><span class="list-all"><small class="text-nowrap">Status : <strong><span class="' . $text_color . '"> ' . $status . '</span></strong></small>
                    </span></p>';
                })
                ->rawColumns(['title', 'action', 'status', 'status', 'group', 'topic', 'activity', 'datetime'])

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
        return view('moderator.meeting.list', compact('groupMaster', 'topicMaster', 'activityMaster'));
    }

    public function meetingDetils(Request $request, $meeting_id)
    {
        //dd($meeting_id);
        $meeting_id = decodeC($meeting_id);
        $mod_id = Auth::guard('moderator')->user()->id;

        $data = MeetingRoster::with(['getGroupMaster', 'getTopicMaster', 'getActivityMaster'])
            //->where('meeting_rosters.status', 1)
            ->where('meeting_rosters.moderator_id', $mod_id)
            ->where('meeting_rosters.id', $meeting_id)
            ->select('meeting_rosters.*')->first();

        if (!is_null($data->description)) {
            $data->description = html_entity_decode($data->description);
        }

        if (!is_null($data->datetime)) {
            $data->date = date('m/d/Y', strtotime($data->datetime));
            $data->time =  date('h:i A', strtotime($data->datetime));
        }

        //$status = $data->status == '1' ? 'Active' : 'Inactive';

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
                $status = 'Completed';
            } elseif ($data->call_status == 2) {
                $status = 'Meeting link generated';
                $text_color = 'text-center text-info';
            } elseif ($data->call_status == 3) {
                $status = 'Meeting link regenerated';
                $text_color = 'text-center text-warning';
            }
        }

        //$status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';
        $data->status_text = ' <p class="' . $text_color . '">' . $status . '</p>';

        /***:- patient details -:****/
        $patient_list = attachedPatientList($meeting_id);


        //dd($patient_list);

        return view('moderator.meeting.meeting', compact('data', 'patient_list'));
    }

    public function meetingPatientList(Request $request)
    {
        if ($request->ajax() && $request->isMethod('post')) {

            $meeting_id = $request->input('meeting_id');
            $meeting_id = decodeC($meeting_id);
            $mod_id = Auth::guard('moderator')->user()->id;

            $group_id = [];
            $meeting_group_id = DB::table('meeting_groups')
                ->join('group_masters', 'group_masters.id', '=', 'meeting_groups.group_id')
                ->where('group_masters.status', '!=', '2')
                ->where('meeting_groups.meeting_id', $meeting_id)
                ->select('meeting_groups.group_id')->get();

            if (count($meeting_group_id) > 0) {
                $group_id = $meeting_group_id->pluck('group_id')->toArray();
            }

            $topic_id = [];
            $meeting_topic_id = DB::table('meeting_topics')
                ->join('topic_masters', 'topic_masters.id', '=', 'meeting_topics.topic_id')
                ->where('topic_masters.id', '!=', '2')
                ->where('meeting_topics.meeting_id', $meeting_id)->select('meeting_topics.topic_id')->get();

            if (count($meeting_topic_id) > 0) {
                $topic_id = $meeting_topic_id->pluck('topic_id')->toArray();
            }


            $activity_id = [];
            $meeting_activity_id = DB::table('meeting_activities')
                ->join('activity_masters', 'activity_masters.id', '=', 'meeting_activities.activity_id')
                ->where('activity_masters.id', '!=', '2')
                ->where('meeting_id', $meeting_id)->select('meeting_activities.activity_id')->get();

            if (count($meeting_activity_id) > 0) {
                $activity_id = $meeting_activity_id->pluck('activity_id')->toArray();
            }

            //dd($meeting_id, $mod_id, $group_id, $topic_id, $activity_id);

            $data = PatientMaster::with(['getGroupMaster', 'getTopicMaster', 'getActivityMaster'])
                ->where(function ($query) use ($group_id, $topic_id, $activity_id) {

                    $query->orWhereHas('getGroupMaster', function ($q) use ($group_id) {
                        $q->whereIn('group_masters.id', $group_id);
                    });

                    $query->orWhereHas('getTopicMaster', function ($q) use ($topic_id) {
                        $q->whereIn('topic_masters.id', $topic_id);
                    });

                    $query->orWhereHas('getActivityMaster', function ($q) use ($activity_id) {
                        $q->whereIn('activity_masters.id', $activity_id);
                    });
                })
                ->select('patient_masters.*', DB::raw('CONCAT(firstname," ",lastname) as name'), DB::raw('CONCAT(month,"/",day,"/",year) as DOB'));

            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('patient_masters.id desc');
            }

            return DataTables::of($data)

                ->addColumn('action', function ($data) {

                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';


                    $action_buttion = '<p class="' . $status_color . '">' . $status . '</p><div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.patient-master.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-eye " ></i></a></div>';

                    return $action_buttion;
                })


                /*:- edit column -:*/
                ->editColumn('name', function ($data) {
                    return $data->name . '<p><span class="list-all"><small><b>Note : </b>' . $data->note ?? '' . '</small></span></p>';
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
                    $new_date = date('jS F', strtotime($data->DOB));
                    // return $new_date;

                    return ' <p class="text-nowrap">' . $new_date . '</p>';
                })

                ->editColumn('signup_date', function ($data) {

                    if (!is_null($data->signup_date)) {
                        $newDateTime = date('m/d/Y h:i A', strtotime($data->signup_date));
                        $data->signup_date =  $newDateTime;
                    }

                    return $data->signup_date;
                })
                ->rawColumns(['name', 'action', 'group', 'topic', 'activity', 'status', 'DOB'])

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
                })

                ->addIndexColumn()
                ->make(true);
        }

        //return view('admin.patient-master.list', compact('groupMaster', 'topicMaster', 'activityMaster'));
    }


    public function modDeleteProfile(Request $request)
    {
        $id = Auth::guard('moderator')->user()->id;
        $delete_data = ModeratorMaster::findOrFail($id);
        #delete existing file
        if ((!empty($delete_data->pic) || !is_null($delete_data->pic)) && $delete_data->pic !== '') {
            deleteImage('moderator', $delete_data->pic);
            $delete_data->pic = null;
        }

        $delete_data->update();

        $request->session()->flash('notify', [
            'title' => 'File deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('moderator.modProfile');
    }


    public function addMeetingLink(Request $request, $meetingId = null)
    {
        //dd($request->session()->has('accessToken'));

        if (!$request->session()->has('accessToken')) {
            $request->session()->put('meetingId', $meetingId);
            return redirect()->to($this->ringCentral->getAuthUrl());
        }
        $data = [];
        $rcsdk = new \RingCentral\SDK\SDK(
            env('RINGCENTRAL_CLIENTID'),
            env('RINGCENTRAL_CLIENTSECRET'),
            env('RINGCENTRAL_SERVER')
        );
        $platform = $rcsdk->platform();
        $this->accessToken = $request->session()->get('accessToken');
        $platform->auth()->setData($this->accessToken);

        if ($platform->loggedIn() == false) {
            return redirect()->to($this->ringCentral->getAuthUrl());
        }
        $params = [
            'name' => 'Test Meeting',
            'type' => 0,
            'allowJoinBeforeHost' => false,
            'muteAudio' => false,
            'muteVideo' => true,
            'expiresIn' => 48 * 60,
        ];
        try {
            $resp = $platform->post(env('RINGCENTRAL_SERVER') . '/rcvideo/v1/bridges', $params);

            $code = explode("/", $resp->json()->meetingUri);
            $data['meeting_code'] = $code[2];
            $data['joinURL'] = $resp->json()->joinUri;

            $data['meetingUri'] = $resp->json()->meetingUri;
            $data['responseEncode'] = json_encode($resp->json());
            $data['call_status'] = 2;
            //dd($resp->json(), $data, $meetingId);
            $id = decodeC($meetingId);

            //MeetingRoster::where('id', $id)->update($data);
            $link = MeetingRoster::find($id);

            $title = 'Meeting Link Generted Successfully.';
            if (!is_null($link->meeting_code)) {
                $title = 'Meeting Link Regenerted Successfully.';
                $data['call_status'] = 3;
            }
            $link->update($data);

            $request->session()->flash('notify', [
                'title' => $title,
                'message' => '',
                'type' => 'success'
            ]);
            return redirect()->route('moderator.meetingList');
        } catch (\RingCentral\SDK\Http\ApiException $e) {
            $request->session()->flash('notify', [
                'title' => $e->getMessage(),
                'message' => '',
                'type' => 'danger'
            ]);
            return back()->withInput();
        }
    }

    public function cancelMeeting(Request $request, $id)
    {
        /*if (!$request->session()->has('accessToken')) {
            return redirect()->to($this->ringCentral->getAuthUrl());
        }*/

        $delete_data = MeetingRoster::findOrFail(decodeC($id));
        $delete_data->status = 0;
        $delete_data->update();

        $request->session()->flash('notify', [
            'title' => 'Meeting has Cancelled successfuly.',
            'message' => '',
            'type' => 'success'
        ]);

        return response()->json([
            'status' => 1,
            'title' => 'Meeting has Cancelled successfuly.',
            'message' => '',
            'type' => 'success'
        ]);
    }
    public function endMeeting(Request $request, $id)
    {

        $delete_data = MeetingRoster::findOrFail(decodeC($id));
        $delete_data->call_status = 1;
        $delete_data->end_time = date('Y-m-d H:i:s');
        $delete_data->update();

        $request->session()->flash('notify', [
            'title' => 'Meeting ended successfuly.',
            'message' => '',
            'type' => 'success'
        ]);

        return response()->json([
            'status' => 1,
            'title' => 'Meeting call ended successfuly.',
            'message' => '',
            'type' => 'success'
        ]);
    }
    public function callAttendance(Request $request, $id)
    {

        $delete_data = MeetingRoster::findOrFail(decodeC($id));
        $delete_data->call_attendance = 1;
        //  $delete_data->end_time = date('Y-m-d H:i:s');
        $delete_data->update();

        /*$request->session()->flash('notify', [
            'title' => 'Meeting recieved successfuly.',
            'message' => '',
            'type' => 'success'
        ]);*/

        return response()->json([
            'status' => 1,
            'title' => 'Meeting recieved successfuly.',
            'message' => '',
            'type' => 'success'
        ]);
    }
}
