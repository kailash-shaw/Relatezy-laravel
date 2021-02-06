@extends('patient.layout.blank')

@section('page_title')
Profile
@endsection

@section('page_breadcrumb')
<div class="filterBar">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h1 class="main-title">
                    Profile
                </h1>
            </div>
            <div class="col-12 col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Profile
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

    </div>

</div>
@endsection


@section('page_content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="profileCont">

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <b>{{ $error }}</b><br>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if (Session::has('alert-success'))
                <div class="alert alert-success">
                    {{Session::get('alert-success')}}
                </div>
                @endif

                {!! Form::model($userData, ['route' =>
                ['profile'],'method'=>'post','enctype'=>'multipart/form-data','id'=>'patient_master_form'])
                !!}

                <div class="row">
                    <div class="col-12 col-sm-12 text-right ">
                        <span class="btn btn-outline-dark mt-2" title="Patient Code">

                            Patient Code: RTZ{{$userData->id}}
                        </span>
                    </div>

                    <div class="col-sm-12 col-md-6">
                        <label>First Name</label>
                        {{-- <input type="text" class="form-control" value="Jeff"> --}}
                        {!! Form::text('firstname', null, ['class' =>
                        'form-control','placeholder'=>'','required'=>true,'maxlength'=>'255'])
                        !!}

                        @if($errors->has('firstname'))

                        <small class="f-s-12 text-danger">
                            {{$errors->first('firstname')}}
                        </small>

                        @endif

                    </div>
                    <div class="col-sm-12 col-md-6">
                        <label>Initial Last Name</label>
                        {{-- <input type="text" class="form-control" value="D" maxlength="1" /> --}}

                        {!! Form::text('lastname', null, ['class' =>
                        'form-control','placeholder'=>'','required'=>true,'maxlength'=>'1'])
                        !!}

                        @if($errors->has('lastname'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('lastname')}}
                        </small>
                        @endif

                    </div>
                    <div class="col-sm-12 col-md-4">
                        <label>Date of Birth</label>
                        <div class="downArrow">

                            {!! Form::select('month', [''=>'select month']+$monthList, null,
                            ['id'=>'month','class'=>'form-control',
                            'data-placeholder'=>'Select Month' ,'required'=>true]) !!}

                            @if($errors->has('month'))

                            <small class="f-s-12 text-danger">
                                {{$errors->first('month')}}
                            </small>

                            @endif


                            {{-- <select class="form-control">
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                                <option>6</option>
                                <option>7</option>
                                <option>8</option>
                                <option>9</option>
                                <option>10</option>
                                <option>11</option>
                                <option>12</option>
                                <option>13</option>
                                <option>14</option>
                                <option>15</option>
                                <option>16</option>
                                <option>17</option>
                                <option>18</option>
                                <option>19</option>
                                <option>20</option>
                                <option>21</option>
                                <option>22</option>
                                <option value="23" selected>23</option>
                                <option>24</option>
                                <option>25</option>
                                <option>26</option>
                                <option>27</option>
                                <option>28</option>
                                <option>29</option>
                                <option>30</option>
                                <option>31</option>
                            </select> --}}
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <label class="emptyLabel">&nbsp;</label>
                        <div class="downArrow">
                            {!! Form::select('day', [''=>'select date']+$dateList, null,
                            ["id"=>"date","class"=>"form-control",
                            'data-placeholder'=>'Select Day' ,'required'=>true]) !!}

                            @if($errors->has('day'))

                            <small class="f-s-12 text-danger">
                                {{$errors->first('day')}}
                            </small>

                            @endif

                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <label class="emptyLabel">&nbsp;</label>
                        <div class="downArrow">
                            {!! Form::select('year', [''=>'select year']+$yearList, null,
                            ["id"=>"year","class"=>"form-control m-b-5",
                            'data-placeholder'=>'Select Year']) !!}

                            @if($errors->has('year'))

                            <small class="f-s-12 text-danger">
                                {{$errors->first('year')}}
                            </small>

                            @endif
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-12 mt-5">
                        <label>Interest</label>
                        {{-- <input type="text" class="form-control" placeholder="Type your Interests"> --}}

                        {!! Form::text('note', null, ['class' => 'form-control',
                        'placeholder'=>'Type your Interests']) !!}

                        @if($errors->has('note'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('note')}}
                        </small>
                        @endif

                    </div>
                    <div class="col-sm-12 col-md-12">
                        <label>Hobbies</label>
                        {{-- <input type="text" class="form-control" placeholder="Hobbies"> --}}

                        {!! Form::text('hobbies', null, ['class' => 'form-control','placeholder'=>'Hobbies']) !!}

                        @if($errors->has('hobbies'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('hobbies')}}
                        </small>
                        @endif


                    </div>
                    <div class="col-sm-12 col-md-6">
                        <label>Email Address</label>
                        {{-- <input type="text" class="form-control" placeholder="Email"> --}}

                        {!! Form::text('email', null, ['class' => 'form-control','placeholder'=>'Email']) !!}

                        @if($errors->has('email'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('email')}}
                        </small>
                        @endif

                    </div>
                    <div class="col-sm-12 col-md-6">
                        <label>Phone No.</label>
                        {{-- <input type="text" class="form-control" placeholder="Phone"> --}}
                        {!! Form::text('phone', null,
                        ['class' => 'form-control','placeholder'=>'ex: xxx-xxx-xxxx','id'=>'phone']) !!}


                        @if($errors->has('phone'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('phone')}}
                        </small>
                        @endif

                    </div>
                    <div class="col-sm-12 col-md-12">
                        <label>Address</label>
                        {{-- <input type="text" class="form-control" placeholder="Street Address"> --}}

                        {!! Form::text('street_address', null, ['class' => 'form-control',
                        'placeholder'=>'Street Address','maxlength'=>'255']) !!}

                        @if($errors->has('street_address'))

                        <small class="f-s-12 text-danger">
                            {{$errors->first('street_address')}}
                        </small>

                        @endif


                    </div>
                    <div class="col-sm-12 col-md-4">
                        <!-- <label>City</label> -->
                        {{-- <input type="text" class="form-control" placeholder="City"> --}}
                        {!! Form::text('city', null, ['class' =>
                        'form-control','placeholder'=>'City','maxlength'=>'255']) !!}

                        @if($errors->has('city'))

                        <small class="f-s-12 text-danger">
                            {{$errors->first('city')}}
                        </small>

                        @endif

                    </div>
                    <div class="col-sm-12 col-md-5">
                        <!--  <label>State</label> -->
                        <div class="downArrow">
                            {!! Form::select('state', [null=>'Select State']+$stateMaster, null, ['class' =>
                            'default-select2 form-control','id'=>'stateMaster',
                            'data-placeholder'=>'Select State'])
                            !!}

                            @if($errors->has('state'))
                            <small class="f-s-12 text-danger">
                                {{$errors->first('state')}}
                            </small>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <!-- <label>Zip</label> -->
                        {{-- <input type="text" class="form-control" placeholder="Zip"> --}}
                        {!! Form::text('zip', null, ['class' => 'form-control','placeholder'=>'Zip','maxlength'=>'6'])
                        !!}

                        @if($errors->has('zip'))

                        <small class="f-s-12 text-danger">
                            {{$errors->first('zip')}}
                        </small>

                        @endif
                    </div>
                    {{-- <div class="col-sm-12 col-md-4">
                        <label>Registration Code</label>
                        {!! Form::text('code', 'RTZ'.$userData->id, ['class' =>
                        'form-control','placeholder'=>'','readonly'=>true,'disabled'=>true])
                        !!}

                        @if($errors->has('firstname'))

                        <small class="f-s-12 text-danger">
                            {{$errors->first('firstname')}}
                    </small>

                    @endif

                </div> --}}

                <div class="col-sm-12 col-md-12">
                    {{-- <a href="home.html"> --}}
                    <input type="submit" class="btn-default" value="Update" id="update" />
                    {{-- </a> --}}
                </div>
            </div>


            </form>
        </div>
    </div>
</div>
</div>
@endsection


@section('extra_css_cdn')
<link href="{{url('assets')}}/select2-bootstrap//css/select2.min.css" rel="stylesheet" />
@endsection

@push('inline_css')

@endpush


@section('extra_js_cdn')
<script src="{{url('assets/jQueryMask/dist/')}}/jquery.mask.min.js"></script>
<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>
@endsection


@push('inline_js')
<script>
    $(document).ready(function () {
        $('#month,#date,#year,#stateMaster').select2({
            allowClear: true
        });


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

    $('#phone').mask("000-000-0000", {
        clearIfNotMatch: true,
        placeholder: "__/__/____"
    });

</script>
@endpush
