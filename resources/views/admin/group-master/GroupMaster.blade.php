@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Group Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Group Manager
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

        </div>
        <!-- end panel-heading -->
        <!-- begin panel-body -->
        <div class="panel-body">


            @if(isset($data))
            {!! Form::model($data, ['route' => ['admin.group-master.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.group-master.store'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Group Name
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

                <label class="col-md-2 col-form-label">Parent Group Name</label>
                <div class="col-md-4">

                    {!! Form::select('parent_id', [null => 'No Parent Group'] + $category, null, ['class' =>
                    'default-select2 form-control'])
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

                    @if($errors->has('description'))
                    <p>
                        <small class="f-s-12 text-grey-darker">
                            {{$errors->first('description')}}
                        </small>
                    </p>
                    @endif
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
                        {{-- <input type="radio" name="status" id="active" value="1" checked /> --}}
                        <label for="active" class="mr-2">Active</label>

                        {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}

                        {{-- <input type="radio" name="status" id="inactive" value="0" /> --}}
                        <label for="inactive">Inactive</label>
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
                    <a href="{{route( 'admin.group-master.index')}}" class="btn btn-info ">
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

{{-- <script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script> --}}
<script>
    // CKEDITOR.replace('description');

</script>
@endpush
