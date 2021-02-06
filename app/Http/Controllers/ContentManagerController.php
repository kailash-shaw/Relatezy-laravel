<?php

namespace App\Http\Controllers;

use App\ContentManager;
use App\GroupMaster;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;



class ContentManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = ContentManager::where('status', '!=', 2);
            // ->orderBy('gm1.name', 'asc');
            // dd($data->get()->toArray());

            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.content-manager.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.content-manager.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->editColumn('description', function ($data) {
                    return $data->description ?  Str::limit(html_entity_decode($data->description), 50, '...') : '';
                })

                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'status', 'description'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.content-manager.list');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('admin.content-manager.CotentMananer');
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
        ContentManager::create($data);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.content-manager.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\GroupMaster  $groupMaster
     * @return \Illuminate\Http\Response
     */
    public function show(GroupMaster $groupMaster)
    {
        //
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
        $data = ContentManager::findOrFail($id);
        if (!is_null($data)) {
            $data->description = html_entity_decode($data->description);
        }

        return view('admin.content-manager.CotentMananer', compact('data'));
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
        $update_data = ContentManager::where('id', $id)->update($form_inputs);

        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.content-manager.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\GroupMaster  $groupMaster
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $delete_data = ContentManager::findOrFail(decodeC($id));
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
            'title' => 'required',
            'status' => 'required',
        ];
        $message = [
            // 'title.required' => 'A group master name is required',
            // 'status.required' => 'A group master status is required',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
