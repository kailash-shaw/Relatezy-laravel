<?php

namespace App\Http\Controllers;

use App\GroupMaster;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

use DB;

class GroupMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = DB::table('group_masters as gm1')
                ->leftJoin('group_masters as gm2', 'gm2.id', '=', 'gm1.parent_id')
                ->where('gm1.status', '!=', '2')
                ->select([
                    'gm1.id', 'gm1.name', 'gm1.ordering', 'gm1.status', 'gm1.description',
                    'gm2.name as parent_name'
                ]);

            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('case when gm1.ordering is null then 1 else 0 end, gm1.ordering asc,gm1.name asc, gm1.id desc');
            }
            // dd($order);
            // $data->orderBy('gm1.id', 'desc');
            // $data->orderBy('gm1.ordering', 'asc');
            // $data->orderBy('gm1.name', 'asc');

            // dd($data->get()->toArray());
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.group-master.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.group-master.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })
                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->editColumn('ordering', function ($data) {
                    $ordering = $data->ordering ?? '';
                    return '<div class="text-center"><input type="number" min="1"  class="input-order" 
                    data-ordering="' . $ordering . '" name="ordering" data-href="' . route('admin.group-master.show', encodeC($data->id)) . '" value="' . $ordering . '" onchange="updateOrder(this)" ></div>';
                })
                ->editColumn('parent_name', function ($data) {
                    return $data->parent_name ? $data->parent_name : '-';
                })
                ->rawColumns(['action', 'ordering', 'status'])
                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.group-master.list');
    }


    /****
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category = GroupMaster::where('status', '1')->whereNull('parent_id')->select('id', 'name')->get()->pluck('name', 'id')->toArray();

        $max_count = GroupMaster::where('status', '!=', '2')->max('ordering');
        $max_count = !is_null($max_count) ? $max_count + 1 : 1;

        return view('admin.group-master.GroupMaster', compact('category', 'max_count'));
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
        $data = $request->except('_token');
        $data['description'] = htmlentities($data['description']);
        GroupMaster::create($data);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.group-master.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\GroupMaster  $groupMaster
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        //dd($request->all(), $id);
        $id = decodeC($id);
        $order = $request->input('order_num');
        if (!empty($order)) {

            GroupMaster::where('id', $id)->update(['ordering' => $order]);
            $data = GroupMaster::where('id', '!=', $id)
                ->where('ordering', '>=', $order)
                ->select('id', 'ordering')->orderBy('ordering', 'asc')
                ->get()->toArray();
            foreach ($data as $key => $value) {
                $order++;
                GroupMaster::where('id', $value['id'])->update(['ordering' => $order]);
            }

            return response()->json(['status' => 1, 'msg' => 'Order update successfully.']);
        } else {
            return response()->json(['status' => 0, 'msg' => 'Empty value found.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\GroupMaster  $groupMaster
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {

        $id = decodeC($id);
        $data = GroupMaster::findOrFail($id);
        if (!is_null($data)) {
            $data->description = html_entity_decode($data->description);
        }


        $category = GroupMaster::where('status', '!=', '2')
            ->where('id', '!=', $id)
            ->whereNull('parent_id')
            ->select('id', 'name')
            ->get()->pluck('name', 'id')
            ->toArray();

        $max_count = $data->ordering;
        return view('admin.group-master.GroupMaster', compact('data', 'category', 'max_count'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\GroupMaster  $groupMaster
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $id = decodeC($id);

        #validation
        $this->customValidation($request, $id);
        $form_inputs = $request->except('_token', '_method');
        $form_inputs['description'] = htmlentities($form_inputs['description']);
        $update_data = GroupMaster::where('id', $id)->update($form_inputs);

        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.group-master.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\GroupMaster  $groupMaster
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        $id = decodeC($id);

        $count = DB::table('patient_groups')->where('group_id', $id)->count();
        $count2 = DB::table('meeting_groups')->where('group_id', $id)->count();
        $t_count = $count + $count2;
        if ($t_count > 0) {
            return response()->json([
                'status' => 0,
                'title' => 'Data already in used!',
                'message' => 'We can not delete it right now.',
                'type' => 'warning'
            ]);
        }

        $delete_data = GroupMaster::findOrFail($id);
        $delete_data->status = '2';
        $delete_data->update();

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

        $rules = [
            'name' => 'required',
            'ordering' => 'required',
            'status' => 'required',
        ];
        $message = [
            'name.required' => 'A group master name is required',
            'ordering.required' => 'A sequence number is required',
            'status.required' => 'A group master status is required',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
