@extends('moderator.layout.blank')



@section('page_title')
Change Password
@endsection

@section('page_heading')
<h3 class="mt-2">
    Change Password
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
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>

            @endif --}}

        </div>
        <!-- end panel-heading -->
        <!-- begin panel-body -->
        <div class="panel-body">



            @if (Session::has('alert-danger'))
            <div class="alert alert-danger">
                <p>{{Session::get('alert-danger')}}</p>
            </div>

            @endif


            {!! Form::open(['route'
            =>['moderator.modChangePassword'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}



            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Old Password</label>
                <div class="col-md-4">
                    {!! Form::password('current_pwd',
                    ['class' => 'form-control m-b-5','placeholder'=>'']) !!}

                    @if($errors->has('current_pwd'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('current_pwd')}}
                        </small>
                    </p>
                    @endif

                </div>
            </div>

            <div class="form-group row m-b-15">

                <label class="col-md-2 col-form-label">New Password</label>
                <div class="col-md-4">
                    {!! Form::password('password',
                    ['class' => 'form-control m-b-5','placeholder'=>''])
                    !!}


                    @if($errors->has('password'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('password')}}
                        </small>
                    </p>
                    @endif

                </div>
            </div>

            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Confirm Password</label>
                <div class="col-md-4">
                    {!! Form::password('cpassword',
                    ['class' => 'form-control m-b-5','placeholder'=>''])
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



            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary m-r-5">
                        <i class="fa fa-lg fa-save "></i>
                        Save
                    </button>
                    <a href="{{route('moderator.modDashboard')}}" class="btn btn-info ">
                        <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
                        Back
                    </a>
                </div>
            </div>



            {{-- <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label"></label>
                    <div class="col-md-10">
                        <button type="submit" class="btn btn-sm btn-outline-primary m-r-5">Save</button>
                        <a href="{{route('admin.dashboard')}}" class="btn btn-sm btn-outline-danger">Back</a>
        </div>
    </div> --}}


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


@push('inline_js')
<!--:- add js code -:---->
<script>

</script>
@endpush
