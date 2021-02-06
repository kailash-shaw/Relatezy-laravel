@extends('moderator.Auth.auth_layout')

@section('page_title')
Login - {{env('APP_NAME')}}
@endsection

@section('page_content')
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="text-center card-logo mt-3"><img src="{{url('assets')}}/img/logo-lg-admin.png"></div>
                <div class="card shadow-lg border-0 rounded-lg mt-3">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center font-weight-light my-4">Login</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())

                        <div class="alert alert-danger">
                            {{-- <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                            @endforeach
                            </ul> --}}
                            Please enter correct login information.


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
                        Form::open(['route'=>['moderator.modLogin'],'method'=>'post','enctype'=>'multipart/form-data'])
                        !!}
                        <div class="form-group">
                            <label class="small mb-1" for="inputEmailAddress">Email</label>

                            {!! Form::text('email', null, ['class' => 'form-control
                            py-4','placeholder'=>'Enter email address','id'=>'inputEmailAddress']) !!}

                            {{-- <p>
                                @if($errors->has('email'))
                                <small class="f-s-12 text-danger">
                                    {{$errors->first('email')}}
                            </small>
                            @endif
                            </p> --}}

                        </div>

                        <div class="form-group">
                            <label class="small mb-1" for="inputPassword">Password</label>

                            {!! Form::password('password', ['class' => 'form-control
                            py-4','placeholder'=>'Enter password','id'=>'inputPassword']) !!}

                            {{-- <p>
                                @if($errors->has('password'))
                                <small class="f-s-12 text-danger">
                                    {{$errors->first('password')}}
                            </small>
                            @endif
                            </p> --}}

                        </div>
                        {{-- <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input name="remember" class="custom-control-input" id="rememberPasswordCheck"
                                    type="checkbox" value="1" />
                                <label class="custom-control-label" for="rememberPasswordCheck">
                                    Remember password
                                </label>
                            </div>
                        </div> --}}


                        <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                            <a class="small" href="{{route('moderator.modPasswordResetLink')}}">Forgot Password?</a>
                            {!! Form::submit('Login', ['class'=>'btn btn-primary']) !!}

                        </div>
                        {!! Form::close() !!}
                    </div>
                    {{-- <div class="card-footer text-center">

                </div> --}}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
