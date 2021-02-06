@extends('admin.layout.blank')


@section('page_title')
Moderator Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Moderator Manager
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
                {!! Form::model($data, ['route' => ['admin.moderator-master.update',
                encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
                @method('PUT')
                @else
                {!! Form::open(['route'
                =>['admin.moderator-master.store'],'method'=>'post','enctype'=>'multipart/form-data'])
                !!}
                @endif


                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Name
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>

                    </label>
                    <div class="col-md-10">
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


                    <label class="col-form-label col-md-2">Alternative Email</label>
                    <div class="col-md-4">
                        {!! Form::text('email2', null, ['class' => 'form-control
                        m-b-5','placeholder'=>'','maxlength'=>'255']) !!}

                        @if($errors->has('email2'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('email2')}}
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
                        {!! Form::text('phone1', null,
                        ['class' => 'form-control m-b-5','placeholder'=>'ex:
                        xxx-xxx-xxxx','id'=>'phone1','required'=>true,'maxlength'=>'255']) !!}

                        <p>
                            @if($errors->has('phone1'))
                            <small class="f-s-12 text-danger">
                                {{$errors->first('phone1')}}
                            </small>
                            @endif
                        </p>
                    </div>
                    <label class="col-form-label col-md-2">Alternative Phone#</label>
                    <div class="col-md-4">
                        {!! Form::text('phone2', null,
                        ['class' => 'form-control m-b-5','placeholder'=>'ex:
                        xxx-xxx-xxxx','id'=>'phone2','maxlength'=>'255']) !!}

                        <p>
                            @if($errors->has('phone2'))
                            <small class="f-s-12 text-danger">
                                {{$errors->first('phone2')}}
                            </small>
                            @endif
                        </p>
                    </div>
                </div>

                @if (isset($data))
                <div class="form-group row m-b-15" id="display_password_checkbox">
                    <label class="col-form-label col-md-2">Do you want to change password? </label>
                    <div class="col-md-4">
                        {!! Form::checkbox('display_password_checkbox', 1,
                        null,['id'=>'password_changed_status']); !!}
                        {{-- <input type="checkbox" name="password_changed_status" id="password_changed_status" value="1"> --}}
                    </div>
                </div>
                @endif


                <div class="form-group row m-b-15" id="display_password">
                    <label class="col-form-label col-md-2">Password
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>
                    </label>
                    <div class="col-md-4">
                        {!! Form::password('password', ['class' => 'form-control
                        m-b-5','placeholder'=>'Password'])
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
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>
                    </label>
                    <div class="col-md-4">

                        {!! Form::password('cpassword', ['class' => 'form-control
                        m-b-5','placeholder'=>'confirm password'])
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
                    <label class="col-form-label col-md-2">Bio

                    </label>
                    <div class="col-md-10">
                        {!! Form::textarea('bio', null, ['class' => 'form-control m-b-5','placeholder'=>'','rows'=>3])
                        !!}

                        @if($errors->has('bio'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('bio')}}
                            </small>
                        </p>
                        @endif
                    </div>
                </div>

                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Upload Photo

                    </label>
                    <div class="col-md-4">
                        {!! Form::file('file', ['class' => 'm-b-5','placeholder'=>'pic']) !!}
                        <small> <b>Image size : The best profile picture size is 200x200px </b></small>
                        @if($errors->has('file'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('file')}}
                            </small>
                        </p>
                        @endif
                    </div>
                    @if (isset($data))

                    <div class="col-md-4">
                        <a data-fancybox data-fancybox="pic"
                            href={{is_null($data->pic) ? url('assets/img/default_profile_image.jpg') : url('uploads/moderator/original', $data->pic)}}>

                            <img src="{{is_null($data->pic) ? url('assets/img/default_profile_image.jpg') : url('uploads/moderator/preview', $data->pic)}}"
                                alt="" class="img img-thumbnail img-responsive" height="100" width="100"></a>


                        @if (!is_null($data->pic))

                        <a data-href="{{route( 'admin.moderator-master.show',encodeC($data->id))}}"
                            href="javascript:void(0)" onclick="deleteProfile(this)" class="btn btn-danger ">
                            <i class="fa fa-lg fa-trash"></i>

                        </a>
                        @endif

                        @if($errors->has('pic'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('pic')}}
                            </small>
                        </p>
                        @endif
                    </div>
                    @endif

                </div>

                <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label">Status
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>
                    </label>
                    <div class="col-md-10">
                        <div class="radio radio-css is-valid radio-inline">
                            {!! Form::radio('status', '1', true,['id'=>'active']); !!}

                            <label for="active" class="mr-2">Active</label>

                            {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}
                            <label for="inactive">Inactive</label>

                        </div>
                        @if($errors->has('status'))
                        <p>
                            <small class="f-s-12 text-grey-darker">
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

@if (isset($data))
<script type="text/javascript">
    $(document).ready(function () {
        $('#display_password').hide();

        if ($('#password_changed_status').is(":checked")) {
            $('#display_password').show();
        }
    });

</script>
@endif

<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
        $("#password_changed_status").change(function () {
            if ($(this).is(":checked")) {
                $('#display_password').show();
            } else {
                $('#display_password').hide();
            }
        });
    });

    $('#phone1,#phone2').mask("000-000-0000", {
        clearIfNotMatch: true,
        placeholder: "__/__/____"
    });



    function deleteProfile(id) {

        const delete_url = $(id).data('href');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {
                const csrf_token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: 'get',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (data) => {
                        // swalWithBootstrapButtons.fire(
                        // 'Deleted!',
                        // 'Your file has been deleted.',
                        // 'success'
                        // )
                        location.reload(true);
                    }
                })
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                // 'Cancelled',
                // 'Your imaginary file is safe :)',
                // 'error'
                // )
            }
        })


    };

</script>
@endpush
