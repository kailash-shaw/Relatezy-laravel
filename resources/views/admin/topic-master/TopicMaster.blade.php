@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Topic Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Topic Manager
</h3>
{{-- <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item active">Topic Master</li>
</ol> --}}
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
            {!! Form::model($data, ['route' => ['admin.topic-master.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.topic-master.store'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Topic Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('name', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'name','required'=>true,'maxlength'=>'255']) !!}

                    <p>
                        @if($errors->has('name'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('name')}}
                        </small>
                        @endif
                    </p>
                </div>

                <label class="col-md-2 col-form-label">Parent Topic Name</label>
                <div class="col-md-4">

                    {!! Form::select('parent_id', [null => 'No Parent Topic'] + $category, null, ['class' =>
                    'default-select2
                    form-control'])
                    !!}


                    @if($errors->has('parent_id'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('parent_id')}}
                        </small>
                    </p>
                    @endif

                </div>

            </div>


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Description</label>
                <div class="col-md-10">
                    {!! Form::textarea('description', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','id'=>'description','rows'=>4]) !!}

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
                <label class="col-form-label col-md-2">Sequence Number
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::number('ordering', $max_count, ['class' => 'form-control m-b-5
                    input-order','placeholder'=>'','min'=>'1','required'=>true])
                    !!}

                    @if($errors->has('ordering'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('ordering')}}
                        </small>
                    </p>
                    @endif
                </div>
            </div>

            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label">Status</label>
                <div class="col-md-10">
                    <div class="radio radio-css is-valid radio-inline">
                        {!! Form::radio('status', '1', true,['id'=>'active']); !!}

                        <label for="active" class="mr-2">Active</label>
                        {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}
                        <label for="inactive">Inactive</label>

                    </div>
                    <div class="radio radio-css is-invalid radio-inline">


                    </div>

                    <p>
                        @if($errors->has('status'))
                        <small class="f-s-12 text-grey-darker">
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
                    <a href="{{route( 'admin.topic-master.index')}}" class="btn btn-info ">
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


@push('inline_js')
<!--:- add js code -:---->

{{-- <script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description');

</script> --}}

@endpush
