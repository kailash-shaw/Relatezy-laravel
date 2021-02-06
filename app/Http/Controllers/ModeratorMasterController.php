<?php

namespace App\Http\Controllers;

use App\ModeratorMaster;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use File;
// use DB;


class ModeratorMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = ModeratorMaster::where('moderator_masters.status', '!=', '2')
                ->select('moderator_masters.*');
            // ->orderBy('name', 'asc');
            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('moderator_masters.id desc');
            }
            return DataTables::of($data)
                /*:- add new html column -:*/

                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a  data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.moderator-master.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete"  data-href="' . route('admin.moderator-master.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })
                /*:- edit column -:*/

                ->editColumn('pic', function ($data) {
                    $profile_image = is_null($data->pic) ? url('assets/img/default_profile_image.jpg') : url('uploads/moderator/thumbnail', $data->pic);
                    return '<a data-fancybox  data-fancybox="pic" href="' . $profile_image . '"><img src="' . $profile_image . '" class="img-thumbnail" align="center" width="60" height="40"></a>';
                })


                ->editColumn('status', function ($data) {
                    // return $data->status == '1' ? 'Active' : 'Inactive';
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->editColumn('phone1', function ($data) {
                    return $data->phone1 . '<p>' . $data->phone2 ?? '' . '</p>';
                })
                ->editColumn('email', function ($data) {
                    return $data->email . '<p>' . $data->email2 ?? '' . '</p>';
                })

                ->rawColumns(['name', 'email', 'activity', 'pic', 'phone1', 'action', 'status'])

                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })
                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.moderator-master.list');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()

    {

        return view('admin.moderator-master.ModeratorMaster');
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
        $data = $request->except('_token', 'file', 'cpassword', 'display_password_checkbox');
        $data['date_added'] = date('Y-m-d');
        $data['password'] = bcrypt($data['password']);
        $banner_img = null;
        if ($request->hasFile('file')) {
            $files = $request->file('file');
            $banner_img = uploadMultiImages($files, 'moderator', null, ['thumbnail' => [100, null], 'preview' => [200, null]]);
        }

        $data['pic'] = $banner_img;



        ModeratorMaster::create($data);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.moderator-master.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\GroupMaster  $patientMaster
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        $id = decodeC($id);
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
        return redirect()->route('admin.moderator-master.edit', encodeC($id));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\patientMaster  $patientMaster
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $id = decodeC($id);
        $data = ModeratorMaster::findOrFail($id);

        return view('admin.moderator-master.ModeratorMaster', compact('data'));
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
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.moderator-master.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PatientMaster  $patientMaster
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $delete_data = ModeratorMaster::findOrFail(decodeC($id));
        //$delete_data->status = '2';

        #delete existing file
        if ((!empty($delete_data->pic) || !is_null($delete_data->pic)) && $delete_data->pic !== '') {
            $imgPath = public_path() . '/uploads/moderator/';
            $originalPath = $imgPath . '/original/';
            if (File::exists($originalPath . $delete_data->pic)) {
                unlink($originalPath . $delete_data->pic);
            }
        }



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
        //  'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100',

        $rules = [
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique('moderator_masters')->ignore($id)],
            'password' => $password_rule,
            'cpassword' =>  $cpassword_rule,
            'phone1' => 'regex:/^\d{3}\-\d{3}\-\d{4}$/',
            'phone2' => $phone2_rule,
            'file' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100',
            'status' => 'required',
        ];
        $message = [
            'name.required' => 'A  name is required',
            'email.required' => 'A valid Email is required',
            'cpassword.required' => 'A confirm password is required.',
            'cpassword.same' => 'Please check confirm password should be same as password.',
            'status.required' => 'A group master status is required',
            'phone1.regex' => 'Primary phone number format should be xxx-xxx-xxxx',
            'phone2.regex' => 'Optional phone number format should be xxx-xxx-xxxx',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
