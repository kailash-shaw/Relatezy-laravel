@extends('admin.Auth/auth_layout')
@section('page_tittle')
Signup - {{env('APP_NAME')}}
@endsection

@section('page_content')
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="text-center card-logo mt-3"><img src="{{url('assets')}}/img/logo-lg-admin.png"></div>

                <div class="card shadow-lg border-0 rounded-lg mt-3">
                    <div class="card-header">
                        <h3 class="text-center font-weight-light my-4">Create Account</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @endif

                        {!! Form::open(['route'=>['signup'],'method'=>'post','enctype'=>'multipart/form-data'])
                        !!}
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small mb-1" for="first_name">First Name</label>

                                    {!! Form::text('first_name', null, ['class' => 'form-control
                                    py-4','placeholder'=>'Enter first name','id'=>'first_name']) !!}

                                    <p>
                                        @if($errors->has('first_name'))
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('first_name')}}
                                        </small>
                                        @endif
                                    </p>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small mb-1" for="last_name">Last Name</label>

                                    {!! Form::text('last_name', null, ['class' => 'form-control
                                    py-4','placeholder'=>'Enter last name','id'=>'last_name']) !!}

                                    <p>
                                        @if($errors->has('last_name'))
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('last_name')}}
                                        </small>
                                        @endif
                                    </p>


                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small mb-1" for="email">Email </label>
                                    {!! Form::text('email', null, ['class' => 'form-control
                                    py-4','placeholder'=>'Enter email','id'=>'email']) !!}

                                    <p>
                                        @if($errors->has('email'))
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('email')}}
                                        </small>
                                        @endif
                                    </p>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small mb-1" for="dob">Date Of Birth</label>

                                    {!! Form::text('dob', null, ['class' => 'form-control
                                    py-4 datepicker','placeholder'=>'Enter date of birth','id'=>'dob']) !!}

                                    <p>
                                        @if($errors->has('dob'))
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('dob')}}
                                        </small>
                                        @endif
                                    </p>

                                </div>
                            </div>
                        </div>


                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small mb-1" for="password">Password</label>
                                    {!! Form::text('password', null, ['class' => 'form-control
                                    py-4','placeholder'=>'Enter password','id'=>'password']) !!}

                                    <p>
                                        @if($errors->has('password'))
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('password')}}
                                        </small>
                                        @endif
                                    </p>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small mb-1" for="cpassword">Confirm Password</label>

                                    {!! Form::text('cpassword', null, ['class' => 'form-control
                                    py-4','placeholder'=>'Enter confirm password','id'=>'cpassword']) !!}

                                    <p>
                                        @if($errors->has('cpassword'))
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('cpassword')}}
                                        </small>
                                        @endif
                                    </p>

                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4 mb-0">
                            {!! Form::submit('Create Account', ['class'=>'btn btn-primary btn-block']) !!}

                        </div>
                        {!! Form::close() !!}
                    </div>
                    <div class="card-footer text-center">
                        <div class="small"><a href="{{url('login')}}">Have an account? Go to login</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page_js_cdn')
<script src="{{url('/')}}/dist/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js">
</script>
@endsection

@section('page_css_cdn')
<link href="{{url('/')}}/dist/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css" rel="stylesheet"
    crossorigin="anonymous" />
@endsection


@push('page_inline_js')
<script>
    $('.datepicker').datepicker({
        format: " M d, yyyy"
    });

</script>
@endpush
@push('page_css_cdn')

@endpush
