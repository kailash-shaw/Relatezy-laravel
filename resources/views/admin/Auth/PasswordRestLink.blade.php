@extends('admin.Auth/auth_layout')
@section('page_title')
Password Recovery - {{env('APP_NAME')}}
@endsection

@section('page_content')
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="text-center card-logo mt-3"><img src="{{url('assets')}}/img/logo-lg-admin.png"></div>
                <div class="card shadow-lg border-0 rounded-lg mt-3">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center font-weight-light my-4 ">Password Recovery</h3>
                    </div>
                    <div class="card-body">
                        <div class="small mb-3 text-muted">Enter your email address and we will send you a
                            link to reset your password.</div>
                        @if ($errors->any())
                        <div class="alert alert-danger">
                                    @foreach ($errors->all() as $error)
                                    {{ $error }}
                                    @endforeach
                                {{-- Please enter correct login information. --}}

                        </div>
                        @elseif (Session::has('alert-danger'))
                        <div class="alert alert-danger">
                                {{Session::get('alert-danger')}}
                        </div>
                        @elseif (Session::has('alert-success'))
                        <div class="alert alert-success">
                            <div class="alert alert-success">
                                {{Session::get('alert-success')}}
                            </div>
                        </div>
                        @endif
                        {!!
                        Form::open(['route'=>['admin.adminPasswordResetLink'],'method'=>'post','enctype'=>'multipart/form-data'])
                        !!}
                        <div class="form-group">
                            <label class="small mb-1" for="inputEmailAddress">Email</label>


                            {!! Form::text('email', null, ['class' => 'form-control
                            py-4','placeholder'=>'Enter email address','id'=>'inputEmailAddress']) !!}
                        </div>
                        <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                            <a class="small" href="{{route('admin.adminLogin')}}">Return to login</a>

                            {!! Form::submit('Reset Password', ['class'=>'btn btn-primary']) !!}
                        </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
