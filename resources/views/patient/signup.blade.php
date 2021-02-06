<!DOCTYPE html>
<html lang="en-us">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" shrink-to-fit="no" />
    <title>Sign Up - {{env('APP_NAME')}}</title>
    @include('patient.layout.header_css')
</head>

<body>
    <div class="bodyCont">
        <header>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="signupHead">
                            <img src="{{url('frontend_patients')}}/images/logo.png" class="img-fluid" />
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <main class="mainCont">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            {{-- <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                            @endforeach
                            </ul> --}}
                            Please enter correct login information.
                        </div>
                        @endif

                        @if (Session::has('alert-danger'))
                        <div class="alert alert-danger">
                            {{Session::get('alert-danger')}}
                        </div>
                        @endif


                        @if (Session::has('alert-success'))
                        <div class="alert alert-success">
                            {{Session::get('alert-success')}}
                        </div>
                        @endif


                        <div class="signUp">
                            {!! Form::open(['route'=>['signup'],'method'=>'post','enctype'=>'multipart/form-data'
                            ,'id'=>'patient_master_form'])
                            !!}
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <label>First Name</label>
                                    {{-- <input type="text" class="form-control"> --}}
                                    {!! Form::text('firstname', null, ['class' =>
                                    'form-control','placeholder'=>'','required'=>true,'maxlength'=>'255'])
                                    !!}

                                    @if($errors->has('firstname'))
                                    <span>
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('firstname')}}
                                        </small>
                                    </span>
                                    @endif


                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <label>Initial Last Name</label>
                                    {{-- <input type="text" class="form-control" maxlength="1"> --}}

                                    {!! Form::text('lastname', null, ['class' => 'form-control
                                    ','placeholder'=>'','required'=>true,'maxlength'=>'1'])
                                    !!}

                                    @if($errors->has('lastname'))
                                    <p>
                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('lastname')}}
                                        </small>
                                    </p>
                                    @endif

                                </div>


                                <div class="col-sm-12 col-md-6">
                                    <label>Date of Birth</label>


                                    <div class="downArrow">

                                        {!! Form::select('month', [''=>'select month']+$monthList, null,
                                        ['id'=>'month','class'=>'form-control
                                        m-b-5',
                                        'data-placeholder'=>'Select Month' ,'required'=>true]) !!}

                                        @if($errors->has('month'))

                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('month')}}
                                        </small>

                                        @endif

                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <label class="emptyLabel">&nbsp;</label>
                                    <div class="downArrow">

                                        {!! Form::hidden('day_val', Session::has('day_val')?Session::get('day_val'):'',
                                        ['id'=>'day_val']) !!}


                                        {!! Form::select('day', [''=>'select day']+$dayList, old('day'),
                                        ["id"=>"date","class"=>"form-control
                                        m-b-5",
                                        'data-placeholder'=>'Select Day' ,'required'=>true]) !!}

                                        @if($errors->has('day'))

                                        <small class="f-s-12 text-danger">
                                            {{$errors->first('day')}}
                                        </small>

                                        @endif

                                    </div>
                                </div>
                                @if (Session::has('code'))
                                <div class="col-sm-12 col-md-6 mt-5">
                                    <label>Registration Code</label>



                                    {!! Form::text('code', null, ['class'
                                    =>'form-control','id'=>'r_code','placeholder'=>'','required'=>true,'maxlength'=>'255'])
                                    !!}

                                    @if($errors->has('code'))
                                    <small class="f-s-12 text-danger">
                                        {{$errors->first('code')}}
                                    </small>
                                    @endif
                                </div>
                                @endif
                                <div class="col-sm-12 col-md-12 mt-4">
                                    {{-- <a href="javascript:$('form').submit()"> --}}
                                    <input type="submit" class="btn-default" value="Sign up" id="signup">
                                    {{-- </a> --}}
                                    @if (Session::has('code'))
                                    <p>
                                        If you don't remember your registration code, please contact the administrator
                                        using <i class="fa fa-phone-square-alt"></i>
                                        {{$admin->phone_number}} or <i class="fa fa-envelope"></i>
                                        {{$admin->email}}.
                                    </p>
                                    @endif
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="siteFooter">
            @include('patient.layout.footer')

            @include('patient.layout.footer_js')
        </footer>
    </div>

    <link href="{{url('assets')}}/select2-bootstrap//css/select2.min.css" rel="stylesheet" />
    <script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>

    @if (Session::has('code'))
    <script>
        $(document).ready(function () {
            $("#r_code").focus();
        });

    </script>
    @endif
    <script>
        $(document).ready(function () {
            $('[data-toggle="tooltip"]').tooltip();
            $('#month,#date').select2({
                allowClear: true
            });


            $('#date').html('<option value="">Select month first</option>');
            var month = $('#month').val();
            var day_val = $('#day_val').val();

            if (month) {
                $.ajax({
                    type: 'POST',
                    async: "false",
                    url: '{{route("getDateByMonth")}}',
                    data: {
                        month_val: month
                    },
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (html) {
                        $('#date').html(html);
                        if (day_val) {
                            $('#date').val(day_val);
                        }

                    }
                });
            } else {
                $('#date').html('<option value="">Select month first</option>');
            }
            // });

        });

        $('#month').on('change', function () {
            //$('#month').html('<option value="">Select country first</option>');
            $('#date').html('<option value="">Select month first</option>');
            var month = $(this).val();
            if (month) {
                $.ajax({
                    type: 'POST',
                    async: "false",
                    url: '{{route("getDateByMonth")}}',
                    data: {
                        month_val: month
                    },
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (html) {
                        $('#date').html(html);
                    }
                });
            } else {
                $('#date').html('<option value="">Select month first</option>');
            }
        });

    </script>
</body>

</html>
