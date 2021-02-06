@extends('moderator.layout.blank')



@section('page_title')
Meeting Details
@endsection

@section('page_heading')
<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Meeting Details
        </h3>
    </div>
    @if(isset($data))
    @if ($data->status==1&& !is_null($data->joinURL))
    <div class="col-4 col-sm-3 text-right">
        <a data-toggle="tooltip" data-placement="right" title="JOIN MEETING" href="{{$data->joinURL}}"
            class="btn btn-warning mt-2" target="blank"><i class="fa fa-lg fa-video "></i>
            JOIN NOW
        </a>
    </div>
    @endif
    @endif

</div>

@endsection


@section('content')

<div class="row">
    <!-- begin col-6 -->
    <div class="col-lg-12">
        <!-- begin panel -->
        <div class="panel panel-primary" data-sortable-id="form-stuff-1">
            <!-- begin panel-heading -->
            <div class="panel-heading">

            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">


                @if(isset($data))
                {!! Form::model($data, ['route' => ['admin.meeting-manager.update',
                encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
                @endif
                {!! Form::hidden('meeting_id', encodeC($data->id), ['id'=>'meeting_id']) !!}

                <div class="form-group row m-b-15">

                    <label class="col-form-label col-md-2">Title : </label>
                    <div class="col-md-4">
                        {!! Form::text('title', null, ['class' => 'form-control
                        m-b-5','placeholder'=>'','disabled'=>true])
                        !!}
                    </div>

                    <label class="col-form-label col-md-2">Meeting Code : </label>
                    <div class="col-md-4">
                        {!! Form::text('meeting_code', null, ['class' => 'form-control m-b-5',
                        'placeholder'=>'','disabled'=>true])
                        !!}
                    </div>

                </div>


                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Meeting Date : </label>
                    <div class="col-md-4">
                        {!! Form::text('date', null,
                        ['class' => 'form-control m-b-5','placeholder'=>'','id'=>'meetingDate','disabled'=>true
                        ])
                        !!}

                        @if($errors->has('date'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('date')}}
                            </small>
                        </p>
                        @endif
                    </div>
                    <label class="col-form-label col-md-2">Meeting Time : </label>
                    <div class="col-md-4">


                        {!! Form::text('time', null,
                        ['class' => 'form-control m-b-5','placeholder'=>'','id'=>'meetingTime','disabled'=>true
                        ])
                        !!}
                    </div>
                </div>


                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Description : </label>
                    <div class="col-md-10">
                        {!! Form::textarea('description', null, ['class' => 'form-control

                        m-b-5','placeholder'=>'','id'=>'description','rows'=>3,'disabled'=>true]) !!}

                        <p>
                            @if($errors->has('description'))
                            <small class="f-s-12 text-grey-darker">
                                {{$errors->first('description')}}
                            </small>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="form-group row m-b-15">

                    <label class="col-md-2 col-form-label">Group : </label>
                    <div class="col-md-10">
                        <p>
                            @forelse ($data->getGroupMaster as $item)
                            <span class="badge badge-info badge-font-size ">{{$item->name}}</span>
                            @empty
                            <span class="badge badge-info badge-font-size ">NA</span>
                            @endforelse
                        </p>

                    </div>

                </div>

                <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label">Topic : </label>
                    <div class="col-md-10">

                        <p>
                            @forelse ($data->getTopicMaster as $item)
                            <span class="badge badge-info badge-font-size ">{{$item->name}}</span>
                            @empty
                            <span class="badge badge-info badge-font-size ">NA</span>
                            @endforelse
                        </p>
                    </div>
                </div>
                <div class="form-group row m-b-15">

                    <label class="col-md-2 col-form-label">Activity : </label>
                    <div class="col-md-10">
                        <p>

                            @forelse ($data->getActivityMaster as $item)
                            <span class="badge badge-info badge-font-size ">{{$item->name}}</span>
                            @empty
                            <span class="badge badge-info badge-font-size ">NA</span>
                            @endforelse
                        </p>
                    </div>
                </div>

                {{-- <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">
                        Meeting Join Url
                    </label>
                    <div class="col-md-10">
                        {!! Form::text('joinURL', null, ['class' => 'form-control m-b-5',
                        'placeholder'=>'','required'=>true,'maxlength'=>'255', 'readonly'=>true,'diasbled'=>true])
                        !!}
                    </div>

                </div>
                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">
                        Meeting Code
                    </label>
                    <div class="col-md-10">
                        {!! Form::text('meeting_code', null, ['class' => 'form-control m-b-5',
                        'placeholder'=>'','required'=>true,'maxlength'=>'255', 'readonly'=>true,'diasbled'=>true])
                        !!}
                    </div>

                </div> --}}


                <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label">Status : </label>
                    <div class="col-md-10">
                        <div class="radio radio-css is-valid radio-inline">
                            <label for="active" class="mr-2">{!!$data->status_text!!}</label>
                        </div>

                    </div>
                </div>


                {{-- 
                <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label"></label>
                    <div class="col-md-10">

                        <a href="{{route( 'moderator.meetingList')}}" class="btn btn-info ">
                <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
                Back
                </a>
            </div>
        </div> --}}


        {!! Form::close() !!}

    </div>
    <!-- end panel-body -->

</div>
<!-- end panel -->


{{-- <div class="card mb-4">
    <div class="card-header">
        Patient list
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered dataTable no-footer" id="patientMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="1%">SL</th>
                        <th class="text-nowrap">Name</th>
                        <th class="text-nowrap">DOB</th>
                        <th class="text-nowrap">Group List</th>
                        <th class="text-nowrap">Topic List</th>
                        <th class="text-nowrap">Activity List</th>
                        <th width="80px" class="text-nowrap dt-action text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                </tbody>
            </table>
        </div>
    </div>
</div> --}}

<h3>Interested Patients List</h3>
<hr>
{{-- {{dd($patient_list)}} --}}
<ul class="patient_list_moderator">
    @forelse ($patient_list as $key=>$patient)
    <!-- {{-- <label class="col-form-label col-md-2">Name : </label> --}}


<div class="form-group row m-b-15">

    {{-- <label class="col-form-label col-md-2">Name : </label> --}}
    {{-- <div class="col-md-4" data-toggle="modal" data-target="#pk{{$key}}">
        {{$patient->firstname.' '. $patient->lastname}}
    </div> --}}
</div> -->


    <li>
        <a href="" data-toggle="modal" data-target="#pk{{$key}}">{{$patient->firstname.' '. $patient->lastname}}</a>
    </li>

    <!-- Modal -->
    <div class="modal fade" id="pk{{$key}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="exampleModalLongTitle"><strong>Patient Details</strong>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row m-b-15">

                        <label class="col-md-4 col-5 ">Name : </label>
                        <div class="col-md-8 col-7">
                            <p>{{$patient->firstname.' '. $patient->lastname}}</p>
                        </div>
                    </div>
                    <div class="form-group row m-b-15">
                        <label class="col-md-4 col-5">Date Of Birth : </label>
                        <div class="col-md-8 col-7">
                            <p>
                                {{ordinalSuffix($patient->day) . ' ' . date('F', strtotime(sprintf('%d months', $patient->month))) }}
                            </p>
                        </div>
                    </div>

                    <div class="form-group row m-b-15">
                        <label class="col-md-4 col-5">Street Address: </label>
                        <div class="col-md-8 col-7">
                            <p>{{$patient->street_address}}</p>
                        </div>
                    </div>
                    <div class="form-group row m-b-15">
                        <label class="col-md-4 col-5">Hobbies: </label>
                        <div class="col-md-8 col-7">
                            <p>{!!$patient->hobbies!!}</p>
                        </div>

                    </div>

                    <div class="form-group row m-b-15">

                        <label class="col-md-4 col-5">Group : </label>
                        <div class="col-md-8 col-7">
                            <p>
                                @forelse ($patient->getGroupMaster as $item)
                                <span class="badge badge-info badge-font-size ">{{$item->name}}</span>
                                @empty
                                <span class="badge badge-info badge-font-size ">NA</span>
                                @endforelse
                            </p>

                        </div>

                    </div>

                    <div class="form-group row m-b-15">
                        <label class="col-md-4 col-5">Topic : </label>
                        <div class="col-md-8 col-7">

                            <p>
                                @forelse ($patient->getTopicMaster as $item)
                                <span class="badge badge-info badge-font-size ">{{$item->name}}</span>
                                @empty
                                <span class="badge badge-info badge-font-size ">NA</span>
                                @endforelse
                            </p>
                        </div>
                    </div>
                    <div class="form-group row m-b-15">

                        <label class="col-md-4 col-5">Activity : </label>
                        <div class="col-md-8 col-7">
                            <p>

                                @forelse ($patient->getActivityMaster as $item)
                                <span class="badge badge-info badge-font-size ">{{$item->name}}</span>
                                @empty
                                <span class="badge badge-info badge-font-size ">NA</span>
                                @endforelse
                            </p>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Close</button>
                    {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                </div>
            </div>
        </div>
    </div>


    @empty
    No patient Interested Till Now.
    @endforelse


</ul>
<hr>


<div class="form-group row m-b-15">
    <label class="col-md-2 col-form-label"></label>
    <div class="col-md-10 text-right">

        <a href="{{route( 'moderator.meetingList')}}" class="btn btn-info ">
            <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
            Back
        </a>
    </div>
</div>

</div>
<!-- end col-6 -->
</div>
<!-- end row -->
@endsection

@section('inline_css_cdn')
@endsection


@section('inline_js_cdn')
@endsection

@push('inline_js')
<script type="text/javascript">
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    // var oTable = $('#patientMaster').DataTable({
    //     processing: true,
    //     serverSide: true,
    //     bFilter: false,
    //     dom: "<'row'<'col-sm-3'l><'col-sm-3'f><'col-sm-6'p>>" + "<'row'<'col-sm-12'tr>>" +
    //         "<'row'<'col-sm-5'i><'col-sm-7'p>>",
    //     pageLength: 25,
    //     order: [
    //         // [0, 'desc'],

    //     ],
    //     columnDefs: [{
    //         'orderable': false,
    //         'targets': [0, 3, 4, 5]
    //     }],
    //     ajax: {
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         },
    //         method: 'post',
    //         url: '{{route("moderator.meetingPatientList")}}?ajaxData=1',
    //         data: function (d) {
    //             d.meeting_id = $('input[name=meeting_id]').val();

    //         }
    //     },

    //     columns: [{
    //             data: 'DT_RowIndex',
    //             name: 'patient_masters.id',
    //             orderable: false,
    //             searchable: false
    //         },
    //         {
    //             data: 'name',
    //             name: 'name'
    //         },
    //         {
    //             data: 'DOB',
    //             name: 'DOB'
    //         },
    //         {
    //             data: 'group',
    //             name: 'getGroupMaster.name'
    //         },
    //         {
    //             data: 'topic',
    //             name: 'getTopicMaster.name'
    //         },
    //         {
    //             data: 'activity',
    //             name: 'getActivityMaster.name'
    //         },
    //         {
    //             data: 'action',
    //             name: 'action',
    //             orderable: false,
    //             searchable: false
    //         }

    //     ]
    // });

</script>

@endpush
