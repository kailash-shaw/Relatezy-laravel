@extends('moderator.Auth.auth_layout')
@section('page_title')
Password Change - {{env('APP_NAME')}}
@endsection

@section('page_content')
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="text-center card-logo mt-3"><img src="{{url('assets')}}/img/logo-lg-admin.png"></div>
                <div class="card shadow-lg border-0 rounded-lg mt-3">
                    <div class="card-header">
                        <h3 class="text-center font-weight-light my-4">Password Change</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                        <div class="alert alert-danger">

                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                        @elseif (Session::has('alert-danger'))

                        <div class="alert alert-danger">
                            {{Session::get('alert-danger')}}
                        </div>

                        @elseif (Session::has('alert-success'))

                        <div class="alert alert-success">
                            {{Session::get('alert-success')}}
                        </div>

                        @endif
                        {!!
                        Form::open(['route'=>['moderator.modForgetPassword'],'method'=>'post','enctype'=>'multipart/form-data'])
                        !!}
                        <div class="form-group">
                            <label class="small mb-1" for="password">New Password</label>

                            {!! Form::password('password', ['class' => 'form-control
                            py-4','placeholder'=>'Enter new password','id'=>'password']) !!}

                            @if($errors->has('password'))
                            <p>
                                <small class="f-s-12 text-danger">
                                    {{$errors->first('password')}}
                                </small>
                            </p>
                            @endif
                        </div>

                        <div class="form-group">
                            <label class="small mb-1" for="cpassword">Confirm Password</label>

                            {!! Form::password('cpassword', ['class' => 'form-control
                            py-4','placeholder'=>'Enter confirm password','id'=>'cpassword']) !!}

                            @if($errors->has('cpassword'))
                            <p>
                                <small class="f-s-12 text-danger">
                                    {{$errors->first('cpassword')}}
                                </small>
                            </p>
                            @endif

                        </div>



                        <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                            {{-- <a class="small" href="{{route('admin.adminLogin')}}">Login</a> --}}
                            {!! Form::submit('Submit', ['class'=>'btn btn-primary btn-block']) !!}

                        </div>
                        {!! Form::close() !!}
                    </div>
                    <div class="card-footer text-center">
                        {{-- <div class="small">
                            <a href="{{url('signup')}}">Need an account? Sign up!</a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    </div>
</main>
@endsection
