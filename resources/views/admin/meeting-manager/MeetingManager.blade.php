<?php

$disabled=false;
if(isset($data)){
  $disabled= (!is_null($data->joinURL))?true:false;
}
?>

@extends('admin.layout.blank')



@section('page_title')
Meeting Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Meeting Manager
</h3>
@endsection


@section('content')

<div class="row">
    <!-- begin col-6 -->
    <div class="col-lg-12">
        <!-- begin panel -->
        <div class="panel panel-primary" data-sortable-id="form-stuff-1">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                {{-- @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
            @endif --}}
            @if (Session::has('error'))
            <div class="alert alert-danger">
                {{Session::get('error')}}
            </div>
            @endif
        </div>
        <!-- end panel-heading -->
        <!-- begin panel-body -->
        <div class="panel-body">


            @if(isset($data))
            {!! Form::model($data, ['route' => ['admin.meeting-manager.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.meeting-manager.store'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}
            @endif


            <div class="form-group row m-b-15">

                <label class="col-form-label col-md-2">Title
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-10">
                    {!! Form::text('title', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','required'=>true,'maxlength'=>'255'])
                    !!}

                    @if($errors->has('title'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('title')}}
                        </small>
                    </p>
                    @endif
                </div>


            </div>


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Meeting Date
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('date', null,
                    ['class' => 'form-control m-b-5','placeholder'=>'','id'=>'meetingDate', 'readonly'=> $disabled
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
                <label class="col-form-label col-md-2">Meeting Time
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">


                    {!! Form::text('time', null,
                    ['class' => 'form-control m-b-5','placeholder'=>'','id'=>'meetingTime','readonly'=> $disabled
                    ])
                    !!}

                    @if($errors->has('time'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('time')}}
                        </small>
                    </p>
                    @endif
                </div>
            </div>


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Description</label>
                <div class="col-md-10">
                    {!! Form::textarea('description', null, ['class' => 'form-control

                    m-b-5','placeholder'=>'','id'=>'description','rows'=>3]) !!}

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

                <label class="col-md-2 col-form-label">Select Moderator
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">

                    {!! Form::select('moderatorMaster', [null => 'Select'] + $moderatorMaster, null,
                    ['id'=>'moderatorMaster','class' =>
                    'default-select2 form-control',
                    'data-placeholder'=>'Select Moderator','required'=>true])
                    !!}


                    @if($errors->has('moderatorMaster'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('moderatorMaster')}}
                        </small>
                    </p>
                    @endif

                </div>

                <label class="col-md-2 col-form-label">Select Group </label>
                <div class="col-md-4">

                    {!! Form::select('groupMaster[]', $groupMaster, null, ['class' =>
                    'default-select2 form-control',
                    'id'=>'groupMaster',
                    'multiple'=>true,



                    'data-placeholder'=>'Select Group'])
                    !!}

                </div>

            </div>


            <div class="form-group row m-b-15">


                <label class="col-md-2 col-form-label">Select Topic </label>
                <div class="col-md-4">

                    {!! Form::select('topicMaster[]', $topicMaster, null,
                    ['class' =>
                    'default-select2 form-control',
                    'id'=>'topicMaster',
                    'multiple'=>true,



                    'data-placeholder'=>'Select Topic'])
                    !!}


                    {{-- @if($errors->has('topicMaster'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('topicMaster')}}
                    </small>
                    </p>
                    @endif --}}



                </div>
                <label class="col-md-2 col-form-label">Select Activity </label>
                <div class="col-md-4">

                    {!! Form::select('activityMaster[]', $activityMaster, null, ['class' =>
                    'default-select2 form-control','id'=>'activityMaster',
                    'multiple'=>true,
                    'data-placeholder'=>'Select Activity'])
                    !!}


                    {{-- @if($errors->has('activityMaster'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('activityMaster')}}
                    </small>
                    </p>
                    @endif --}}

                </div>

                @if($errors->has('groupMaster'))
                <p class="offset-md-2 col-md-8">
                    <small class="f-s-12 text-danger">
                        {{$errors->first('groupMaster')}}
                    </small>
                </p>
                @endif
            </div>

            @if (isset($data))
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">RingCentral Id </label>
                <div class="col-md-4">
                    {!! Form::text('meeting_code', null, ['class' => 'form-control m-b-5',
                    'placeholder'=>'','required'=>true,'maxlength'=>'255','readonly'=>true,'diasbled'=>true])
                    !!}

                    @if($errors->has('meeting_code'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('meeting_code')}}
                        </small>
                    </p>
                    @endif
                </div>

            </div>

            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Meeting Join Url
                </label>
                <div class="col-md-10">
                    {!! Form::text('joinURL', null, ['class' => 'form-control m-b-5',
                    'placeholder'=>'','required'=>true,'maxlength'=>'255', 'readonly'=>true,'diasbled'=>true])
                    !!}
                </div>

            </div>
            {{-- <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Meeting Start Url
                </label>
                <div class="col-md-10">
                    {!! Form::text('startURL', null, ['class' => 'form-control m-b-5',
                    'placeholder'=>'','required'=>true,'maxlength'=>'255', 'readonly'=>true,'diasbled'=>true])
                    !!}
                </div>
            </div> --}}

            @endif


            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label">Status</label>
                <div class="col-md-10">
                    <div class="radio radio-css is-valid radio-inline">
                        {!! Form::radio('status', '1', true,['id'=>'active','disabled'=>$disabled,
                        'readonly'=>$disabled]);
                        !!}

                        <label for="active" class="mr-2">Active</label>

                        {!! Form::radio('status', '0', null,['id'=>'inactive','disabled'=>$disabled,
                        'readonly'=>$disabled]);
                        !!}

                        @if (isset($data))
                        @if (!is_null($data->joinURL))
                        <input type="hidden" name="status" value="{{$data->status}}">
                        @endif

                        @endif
                        <label for="inactive">Inactive</label>
                    </div>
                    <p>
                        @if($errors->has('status'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('status')}}
                        </small>
                        @endif
                    </p>

                </div>
            </div>

            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary m-r-5">
                        <i class="fa fa-lg fa-save "></i>
                        Save
                    </button>
                    <a href="{{route( 'admin.meeting-manager.index')}}" class="btn btn-info ">
                        <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
                        Back
                    </a>
                </div>
            </div>


            {!! Form::close() !!}

        </div>
        <!-- end panel-body -->

    </div>
    <!-- end panel -->


    <!-- attached patient list -->
    @if (isset($data))
    <h3>Interested Patients List</h3>
    <hr>
    <ul class="patient_list_moderator">
        @foreach ($patient_list as $key=>$patient)

        <li><a href="" data-toggle="modal" data-target="#pk{{$key}}">
                {{$patient->firstname.' '. $patient->lastname}}</a>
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

                            <label class="col-md-4 col-5">Name : </label>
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
                            <label class="col-form-label col-md-4 v">Hobbies: </label>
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
        @endforeach
    </ul>
    <hr>
    @endif

</div>
<!-- end col-6 -->
</div>
<!-- end row -->
@endsection

@section('inline_css_cdn')
<link rel="stylesheet" href="{{url('assets/DateTimePicker')}}/build/css/bootstrap-datetimepicker.min.css">


<link href="{{url('assets')}}/select2-bootstrap//css/select2.min.css" rel="stylesheet" />

@endsection


@section('inline_js_cdn')



<script src="{{url('assets/popper')}}/js/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="{{url('assets/moment/')}}/js/moment.min.js" type="text/javascript"></script>


<script src="{{url('assets/DateTimePicker')}}/build/js/bootstrap-datetimepicker.min.js"></script>

<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>

<script src="{{url('frontend_patients/js/moment-timezone-with-data-10-year-range.min.js')}}">
</script>

@endsection

@push('inline_js')
@if (isset($data))
@if (is_null($data->joinURL))
<script type="text/javascript">
    $(function () {
        moment.tz.setDefault("America/Los_Angeles");

        $('#meetingDate').datetimepicker({
            timeZone: "America/Los_Angeles",
            format: 'M/D/Y',
            toolbarPlacement: 'bottom',
            showClose: true,
            showClear: true,
            minDate: moment().millisecond(0).second(0).minute(0).hour(0),
            //useCurrent: true
        });

    });

</script>
@else
<script type="text/javascript">
    $(function () {
        moment.tz.setDefault("America/Los_Angeles");

        $('#meetingDate').datetimepicker({
            timeZone: "America/Los_Angeles",
            format: 'M/D/Y',
            toolbarPlacement: 'bottom',
            showClose: true,
            showClear: true
        });

    });

</script>
@endif

@else
<script type="text/javascript">
    $(function () {
        moment.tz.setDefault("America/Los_Angeles");

        $('#meetingDate').datetimepicker({
            timeZone: "America/Los_Angeles",
            format: 'M/D/Y',
            toolbarPlacement: 'bottom',
            showClose: true,
            showClear: true,
            minDate: moment().millisecond(0).second(0).minute(0).hour(0),
            //useCurrent: true
        });

    });

</script>
@endif

<script type="text/javascript">
    $(document).ready(function () {
        $('#moderatorMaster,#groupMaster,#topicMaster,#activityMaster').select2({
            allowClear: true
        });
    });

    $(function () {

        moment.tz.setDefault("America/Los_Angeles");
        var meeting_data = $('#meetingTime').val();
        $('#meetingTime').datetimepicker({
            timeZone: "America/Los_Angeles",
            format: 'LT',
            toolbarPlacement: 'bottom',
            showClose: true,
            showClear: true,
            //useCurrent: true,

            // minDate: new Date('+meeting_data+')
        });



    });

</script>

@endpush
