@extends('patient.layout.blank')
@section('page_title')
Meetings
@endsection

@section('page_breadcrumb')
<div class="filterBar">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h1 class="main-title">Meetings</h1>
            </div>
            <div class="col-12 col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Meetings</li>
                    </ol>
                </nav>
            </div>
            <hr>

            <div class="col-sm-12 col-md-12">
                <form method="GET" action="{{url('meetings')}}" id="meeting_form">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="calenderIcon">
                                    <input type="text" name="date" class="form-control select-date"
                                        placeholder="Select Date" id="date" value="{{Request::get('date')}}"
                                        onchange="this.form.submit()" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="meetingArrow">

                                    {!! Form::select('groupMaster[]', [''=>'Select Group']+$groupMaster,

                                    Request::has('reset')?null:Request::has('first')?$gr_ids:Request::get('groupMaster'),
                                    ['class' =>'default-select2 form-control','id'=>'groupMaster',
                                    'data-live-search'=>'true',
                                    'data-placeholder'=>'Select Group',
                                    'onchange'=>'this.form.submit()','multiple'=>true])
                                    !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="meetingArrow">
                                    {!! Form::select('topicMaster[]', [''=>'Select Topic']+$topicMaster,

                                    Request::has('reset')?null:Request::has('first')?$topic_ids:Request::get('topicMaster'),


                                    ['class' =>'default-select2 form-control','id'=>'topicMaster',
                                    'data-live-search'=>'true','data-placeholder'=>'Select Topic',
                                    'onchange'=>'this.form.submit()','multiple'=>true])
                                    !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="meetingArrow">
                                    {!! Form::select('activityMaster[]', [''=>'Select Activity']+$activityMaster,
                                    Request::has('reset')?null:Request::has('first')?$activity_ids:Request::get('activityMaster'),
                                    ['class' =>'default-select2 form-control','data-placeholder'=>'Select Activity',
                                    'id'=>'activityMaster',
                                    'data-live-search'=>'true', 'onchange'=>'this.form.submit()','multiple'=>true])!!}
                                </div>
                            </div>
                        </div>
                        @if (Request::has('date')||
                        Request::has('groupMaster')||Request::has('topicMaster')||Request::has('activityMaster')||Request::has('first'))

                        <div class="col-md-12 text-center mt-2">
                            <a href="{{url('meetings')}}?reset=1" class="btn btn-danger btn-lg">
                                Show All
                            </a>
                        </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_content')
<div class="meetingBody">
    <div class="container">
        <div class="row">

            {{-- {{dump($data)}} --}}
            @forelse ($data as $key=>$item)
            <div class="col-md-12">
                <div class="meetingCont">

                    <div class="meetingTopics">
                        <h3>{{$item->title}}</h3>
                        <h5><i class="far fa-clock text-warning"></i>
                            {{date('m/d/Y', strtotime($item->datetime))}}
                            <span>{{date('h:i A', strtotime($item->datetime))}}</span></h5>
                        <p>{!! html_entity_decode($item->description) !!}</p>
                    </div>
                    <div class="callTo">
                        <div class="imput_radio">

                            <?php
                               $date1=date_create(date("Y-m-d H:i:s"));
                               $k1=strtotime('-10 minutes', strtotime($item->datetime));
                               $format = (int) ((strtotime(date("Y-m-d H:i:s")) - $k1)/60 );//28800
                            ?>
                            @if ($item->status==1)
                            @if ($format >=0 && $format<=10 ) <input type="checkbox" name="checkbox" id="checkbox1">
                                @if (!is_null($item->joinURL))
                                <a href="{{$item->joinURL}}"
                                    class="btn btn-success' form-control CheckBoxList join-now-btn" target="blank">
                                    JOIN NOW
                                </a>
                                @else
                                <!--:- if meeing url not set  -:--->
                                <input type="checkbox" name="meeting_{{$key}}" id="meeting_{{$key}}"
                                    class="CheckBoxList" data-type="{{encodeC('PatientMeetingRoaster')}}"
                                    data-id="{{encodeC($item->id)}}" data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                                    {{-- {{$item->id==$item->meeting_roster_id?'readonly disabled':''}} --}}
                                    {{$item->id==$item->meeting_roster_id?'checked':''}} onclick="updateFav(this)" />
                                <label
                                    for="meeting_{{$key}}">{{$item->id==$item->meeting_roster_id?'Remove':'INTERESTED'}}

                                    @if ($item->id==$item->meeting_roster_id)
                                    <i class="fa fa-times-circle"></i>
                                    @else
                                    <i class="fa fa-question-circle"></i>
                                    @endif

                                </label>
                                @endif


                                @else
                                <!--:- before meeting time 30 min -:--->
                                <input type="checkbox" name="meeting_{{$key}}" id="meeting_{{$key}}"
                                    class="CheckBoxList" data-type="{{encodeC('PatientMeetingRoaster')}}"
                                    data-id="{{encodeC($item->id)}}" data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                                    {{-- {{$item->id==$item->meeting_roster_id?'readonly disabled':''}} --}}
                                    {{$item->id==$item->meeting_roster_id?'checked':''}} onclick="updateFav(this)" />
                                <label
                                    for="meeting_{{$key}}">{{$item->id==$item->meeting_roster_id?'Remove':'INTERESTED'}}

                                    @if ($item->id==$item->meeting_roster_id)
                                    <i class="fa fa-times-circle"></i>
                                    @else
                                    <i class="fa fa-question-circle"></i>
                                    @endif

                                </label>
                                @endif
                                @else
                                <!---:-canceled meeting -:--->
                                <input type="checkbox" name="canceled" id="canceled" class="CheckBoxList" checked
                                    readonly disabled />
                                <label for="canceled">This meeting is cancelled

                                    @endif



                        </div>
                        <a href="{{url('meeting-detail',encodeC($item->id))}}">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-md-12">
                <div class="meetingCont">

                    <div class="meetingTopics">
                        <h3>No meeting found.</h3>
                    </div>

                </div>
            </div>
            @endforelse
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
<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>
@endsection

@push('inline_js')

@if (Request::has('first'))
<script>
    $(document).ready(function () {
        $('#meeting_form').submit()

    });
</script>

@endif

<script>
    $(document).ready(function () {
        $('#groupMaster,#topicMaster,#activityMaster').select2({
            // allowClear: true
        });

    });

    function updateFav(fav) {
        const tType = $(fav).data('type');
        const tId = $(fav).data('id');
        const checked = $(fav).is(":checked") ? '1' : '0';
        // const checked = '1';
        // return false;
        $.ajax({
            type: 'post',
            url: "{{route('interestedMeetings')}}",
            data: {
                type: tType,
                id: tId,
                val: checked
            },
            cache: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (data) => {
                console.log(data);
                if (data.status == 1) {
                    location.reload(true);
                }
            }
        })
    }


    setInterval(() => {
        location.reload();
    }, 300000);
</script>
@endpush