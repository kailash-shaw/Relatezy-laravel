@extends('admin.layout.blank')

@section('page_title')
Patient Manager
@endsection

@section('page_heading')
<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Patient Manager
        </h3>
    </div>
    @if (isset($data))
    <div class="col-4 col-sm-3 text-right">
        <span class="btn btn-outline-dark mt-2" data-toggle="tooltip" data-placement="right" title="Patient Code">

            Patient Code: RTZ{{$data->id}}
        </span>
    </div>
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
                {{-- @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
            @endif --}}
        </div>
        <!-- end panel-heading -->
        <!-- begin panel-body -->
        <div class="panel-body">

            @if(isset($data))
            {!! Form::model($data, ['route' => ['admin.patient-master.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data','id'=>'patient_master_form']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.patient-master.store'],'method'=>'post','enctype'=>'multipart/form-data'
            ,'id'=>'patient_master_form'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">First Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>
                </label>
                <div class="col-md-4">
                    {!! Form::text('firstname', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','required'=>true,'maxlength'=>'255'])
                    !!}

                    @if($errors->has('firstname'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('firstname')}}
                        </small>
                    </p>
                    @endif
                </div>

                <label class="col-form-label col-md-2">Last Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('lastname', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','required'=>true,'maxlength'=>'1'])
                    !!}

                    @if($errors->has('lastname'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('lastname')}}
                        </small>
                    </p>
                    @endif
                </div>
            </div>

            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Date Of Birth
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::select('month', [''=>'select month']+$monthList, null,
                    ['id'=>'month','class'=>'form-control
                    m-b-5',
                    'data-placeholder'=>'Select Month' ,'required'=>true]) !!}

                    @if($errors->has('month'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('month')}}
                        </small>
                    </p>
                    @endif
                </div>
                <div class="col-md-3">

                    {!! Form::select('day', [''=>'select day']+$dayList, null, ["id"=>"day","class"=>"form-control
                    m-b-5",
                    'data-placeholder'=>'Select Day' ,'required'=>true]) !!}

                    @if($errors->has('day'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('day')}}
                        </small>
                    </p>
                    @endif
                </div>

                <div class="col-md-3">
                    {!! Form::select('year', [''=>'select year']+$yearList, null,
                    ["id"=>"year","class"=>"form-control m-b-5",
                    'data-placeholder'=>'Select Year']) !!}

                    @if($errors->has('year'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('year')}}
                        </small>
                    </p>
                    @endif
                </div>

            </div>


            @if (isset($data))
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Email


                </label>
                <div class="col-md-4">
                    {!! Form::text('email', null, ['class' => 'form-control m-b-5','placeholder'=>'']) !!}

                    @if($errors->has('email'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('email')}}
                        </small>
                    </p>
                    @endif
                </div>


                <label class="col-form-label col-md-2">Phone Number </label>
                <div class="col-md-4">
                    {!! Form::text('phone', null,
                    ['class' => 'form-control m-b-5','placeholder'=>'ex: xxx-xxx-xxxx','id'=>'phone']) !!}

                    <p>
                        @if($errors->has('phone'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('phone')}}
                        </small>
                        @endif
                    </p>
                </div>
            </div>


            {{-- <div class="form-group row m-b-15" id="display_password_checkbox">
                <label class="col-form-label col-md-2">Do you want to change password? </label>
                <div class="col-md-4">
                    {!! Form::checkbox('display_password_checkbox', 1,
                    null,['id'=>'password_changed_status']); !!}

                </div>
            </div> --}}
            @endif


            {{-- 
                <div class="form-group row m-b-15" id="display_password">
                <label class="col-form-label col-md-2">Password
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>
                </label>
                <div class="col-md-4">
                    {!! Form::password('password', ['class' => 'form-control
                    m-b-5','placeholder'=>'','maxlength'=>'255'])
                    !!}

                    @if($errors->has('password'))
                    <p>

                        <small class="f-s-12 text-danger">
                            {{$errors->first('password')}}
            </small>
            </p>
            @endif
        </div>
        <label class="col-form-label col-md-2">Confirm Password
            <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>
        </label>
        <div class="col-md-4">

            {!! Form::password('cpassword', ['class' => 'form-control
            m-b-5','placeholder'=>'','maxlength'=>'255'])
            !!}

            @if($errors->has('cpassword'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('cpassword')}}
                </small>
            </p>
            @endif
        </div>
    </div>
    --}}

    <div class="form-group row m-b-15">
        <label class="col-form-label col-md-2">Street Address</label>
        <div class="col-md-10">
            {!! Form::text('street_address', null, ['class' => 'form-control
            m-b-5','placeholder'=>'','maxlength'=>'255']) !!}

            @if($errors->has('street_address'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('street_address')}}
                </small>
            </p>
            @endif
        </div>
    </div>
    <div class="form-group row m-b-15">

        <label class="col-md-2 col-form-label">Select State </label>
        <div class="col-md-4">

            {!! Form::select('state', [null=>'Select State']+$stateMaster, null, ['class' =>
            'default-select2 form-control','id'=>'stateMaster',
            'data-placeholder'=>'Select State'])
            !!}

            @if($errors->has('state'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('state')}}
                </small>
            </p>
            @endif

        </div>

        {{-- <label class="col-form-label col-md-2">City</label> --}}
        <div class="col-md-3">
            {!! Form::text('city', null, ['class' => 'form-control
            m-b-5','placeholder'=>'City','maxlength'=>'255']) !!}

            @if($errors->has('city'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('city')}}
                </small>
            </p>
            @endif
        </div>

        {{-- <label class="col-form-label col-md-2">Zip</label> --}}
        <div class="col-md-3">
            {!! Form::text('zip', null, ['class' => 'form-control
            m-b-5','placeholder'=>'zip','maxlength'=>'6']) !!}

            @if($errors->has('zip'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('zip')}}
                </small>
            </p>
            @endif
        </div>

    </div>


    <div class="form-group row m-b-15">

        <label class="col-form-label col-md-2">Note</label>
        <div class="col-md-10">
            {!! Form::textarea('note', null, ['class' => 'form-control
            m-b-5','placeholder'=>'','rows'=>3]) !!}

            @if($errors->has('note'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('note')}}
                </small>
            </p>
            @endif
        </div>


    </div>
    <div class="form-group row m-b-15">
        <label class="col-form-label col-md-2">Hobbies</label>
        <div class="col-md-10">
            {!! Form::textarea('hobbies',null , ['class' => 'form-control
            m-b-5','placeholder'=>'','rows'=>3]) !!}

            @if($errors->has('hobbies'))
            <p>
                <small class="f-s-12 text-danger">
                    {{$errors->first('hobbies')}}
                </small>
            </p>
            @endif
        </div>
    </div>



    <div class="form-group row m-b-15">

        <label class="col-md-2 col-form-label">Select Group </label>
        <div class="col-md-4">

            {!! Form::select('groupMaster[]', $groupMaster, null, ['class' =>
            'default-select2 form-control','id'=>'groupMaster','multiple'=>true,
            'data-selected-text-format'=>'count > 3',
            'data-actions-box'=>'true',
            'data-placeholder'=>'Select Group'])
            !!}


            {{-- @if($errors->has('groupMaster'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('groupMaster')}}
            </small>
            </p>
            @endif --}}

        </div>

        <label class="col-md-2 col-form-label">Select Topic </label>
        <div class="col-md-4">

            {!! Form::select('topicMaster[]', $topicMaster, null, ['class' =>
            'default-select2
            form-control','id'=>'topicMaster','multiple'=>true,
            'data-selected-text-format'=>'count > 3',
            'data-actions-box'=>'true',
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
    </div>
    <div class="form-group row m-b-15">
        <label class="col-md-2 col-form-label">Select Activity </label>
        <div class="col-md-4">

            {!! Form::select('activityMaster[]', $activityMaster, null,
            ['class' =>'default-select2 form-control',
            'id'=>'activityMaster',
            'multiple'=>true,

            'data-selected-text-format'=>'count > 3',
            'data-actions-box'=>'true',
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


    </div>

    {{-- <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label">Select Moderator </label>
                    <div class="col-md-10">
                        {!! Form::select('moderatorMaster',   $moderatorMaster, null, ['class' =>
                        'default-select2
                        form-control'])
                        !!}

                        @if($errors->has('moderatorMaster'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('moderatorMaster')}}
    </small>
    </p>
    @endif
</div>
</div> --}}


<div class="form-group row m-b-15">
    <label class="col-md-2 col-form-label">Status</label>
    <div class="col-md-10">
        <div class="radio radio-css is-valid radio-inline">
            {!! Form::radio('status', '1', true,['id'=>'active']); !!}

            <label for="active" class="mr-2">Active</label>

            {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}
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
        <a href="{{route( 'admin.patient-master.index')}}" class="btn  btn-info">
            <i class="far fa-lg  fa-arrow-alt-circle-left"></i>
            Back
        </a>
    </div>
</div>


{!! Form::close() !!}

</div>
<!-- end panel-body -->

</div>
<!-- end panel -->
</div>
<!-- end col-6 -->
</div>
<!-- end row -->
@endsection


@section('inline_css_cdn')
<link href="{{url('assets')}}/select2-bootstrap//css/select2.min.css" rel="stylesheet" />
@endsection

@section('inline_js_cdn')
<script src="{{url('assets/jQueryMask/dist/')}}/jquery.mask.min.js"></script>
<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>
@endsection


@push('inline_js')
<!-- Initialize the plugin: -->
@if (isset($data))
<script type="text/javascript">
    /* $(document).ready(function () {
        $('#display_password').hide();

        if ($('#password_changed_status').is(":checked")) {
            $('#display_password').show();
        }
    });*/

</script>
@endif

<script type="text/javascript">
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
        /* $("#password_changed_status").change(function () {
             if ($(this).is(":checked")) {
                 $('#display_password').show();
             } else {
                 $('#display_password').hide();
             }
         });*/

        //$('#groupMaster,#topicMaster,#activityMaster,#stateMaster,#month,#day,#year').selectpicker();
        $('#groupMaster,#topicMaster,#activityMaster,#stateMaster,#month,#day,#year').select2({
            allowClear: true
        });

        // $('#groupMaster').select2();
    });

    $('#phone').mask("000-000-0000", {
        clearIfNotMatch: true,
        placeholder: "__/__/____"
    });

</script>
@endpush
