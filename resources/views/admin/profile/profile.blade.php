@extends('admin.layout.blank')


@section('page_title')
Profile
@endsection

@section('page_heading')
<h3 class="mt-2">
    Profile Manager
</h3>

@endsection


@section('content')

<div class="row">
    <!-- begin col-6 -->
    <div class="col-lg-12">
        <!-- begin panel -->
        <div class="panel panel-primary" data-sortable-id="form-stuff-1">

            <div class="panel-body">

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(isset($data))
                {!! Form::model($data, ['route' => ['admin.adminProfile',
                encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}

                @endif


                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Name
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>

                    </label>
                    <div class="col-md-4">
                        {!! Form::text('name', null, ['class' => 'form-control
                        m-b-5','placeholder'=>'','required'=>true,'maxlength'=>'255'])
                        !!}

                        @if($errors->has('name'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('name')}}
                            </small>
                        </p>
                        @endif
                    </div>
                </div>

                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Primary Email
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>

                    </label>
                    <div class="col-md-4">
                        {!! Form::text('email', null, ['class' => 'form-control
                        m-b-5','placeholder'=>'','required'=>true,'maxlength'=>'255']) !!}

                        @if($errors->has('email'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('email')}}
                            </small>
                        </p>
                        @endif
                    </div>
                </div>
                <div class="form-group row m-b-15">

                    <label class="col-form-label col-md-2">Primary Phone#
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>
                    </label>
                    <div class="col-md-4">
                        {!! Form::text('phone_number', null,
                        ['class' => 'form-control m-b-5',
                        'placeholder'=>'ex: xxx-xxx-xxxx','id'=>'phone_number','required'=>true,'maxlength'=>'255']) !!}

                        <p>
                            @if($errors->has('phone1'))
                            <small class="f-s-12 text-danger">
                                {{$errors->first('phone_number')}}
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
                        <a href="{{route( 'admin.moderator-master.index')}}" class="btn btn-info ">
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
    </div>
    <!-- end col-6 -->
</div>
<!-- end row -->
@endsection



@section('inline_css_cdn')
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css"> --}}
<link rel="stylesheet" href="{{url('assets/fancybox/css')}}/jquery.fancybox.min.css">
@endsection
@section('inline_js_cdn')
<script src="{{url('assets/jQueryMask/dist/')}}/jquery.mask.min.js"></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script> --}}
<script src="{{url('assets/fancybox/js')}}/jquery.fancybox.min.js"></script>

@endsection


@push('inline_css')
<style type="">
</style>
@endpush


@push('inline_js')

<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    $('#phone_number').mask("000-000-0000", {
        clearIfNotMatch: true,
        placeholder: "__/__/____"
    });

</script>
@endpush
