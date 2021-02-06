@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Content Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Content Manager
</h3>
{{-- <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item active">Group Master</li>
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
            {!! Form::model($data, ['route' => ['admin.content-manager.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.content-manager.store'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Title
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-10">
                    {!! Form::text('title', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'title','required'=>true,'maxlength'=>'255']) !!}

                    <p>
                        @if($errors->has('title'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('title')}}
                        </small>
                        @endif
                    </p>
                </div>
            </div>

            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Description</label>
                <div class="col-md-10">
                    {!! Form::textarea('description', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','id'=>'description']) !!}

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
                <label class="col-md-2 col-form-label">Status</label>
                <div class="col-md-10">
                    <div class="radio radio-css is-valid radio-inline">
                        {!! Form::radio('status', '1', true,['id'=>'active']); !!}
                        <label for="active" class="mr-2">Active</label>

                        {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}
                        <label for="inactive">Inactive</label>

                    </div>

                    @if($errors->has('status'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('status')}}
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
                    <a href="{{route('admin.content-manager.index')}}" class="btn btn-info ">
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

<script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="{{url('assets/ckfinder')}}/ckfinder.js"></script>

<script>
    CKEDITOR.replace('description', {
        filebrowserBrowseUrl: '../../../assets/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../assets/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../assets/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    });

</script>
@endpush
