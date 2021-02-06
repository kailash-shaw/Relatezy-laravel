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
                            <span>{{date('h:i A', strtotime($item->datetime))}}</span>
                        </h5>
                        @if ($item->status==1)
                        @if (!is_null($item->joinURL))
                        <div class="d-flex f-wrap1" style="padding: 10px 0 0; font-size: 20px">
                            <style type="text/css">
                                .d-flex {
                                    display: -webkit-box;
                                    display: -moz-box;
                                    display: -webkit-flex;
                                    display: -ms-flexbox;
                                    display: flex;
                                }

                                .f-wrap {
                                    flex-flow: wrap;
                                }

                            </style>
                            <div><strong>Meeting ID : </strong></div>

                            <div>
                                <input type="text" readonly name="meeting_code" id="input_{{$item->meeting_code}}"
                                    value="{{$item->meeting_code}}" style="border: none; width: 100%; max-width: 150px;
                                    color:#ed1574;">
                            </div>
                            <div style="width: 150px">
                                <strong class="btn btn-sm btn-success" onclick="copyCode('{{$item->meeting_code}}')"><i
                                        class="fas fa-copy"></i>
                                    <b id="copied_{{$item->meeting_code}}">Copy</b>
                                </strong></div>
                        </div>
                        @endif
                        @endif

                        {{-- @if (!is_null($item->meeting_roster_id)) --}}
                        <?php 
                        $status = '';
                        $text_color = 'text-center text-success';
                        if ($item->status == 0) {
                        $status = 'The meeting is cancelled.';
                        $text_color = 'text-center text-danger';
                        } elseif ($item->status == 1) {

                        if ($item->call_status == 0) {
                        $status = 'Waiting for meeting join link.';
                        $text_color = 'text-center text-primary';
                        } elseif ($item->call_status == 1) {
                        $status = 'Ended';
                        } elseif ($item->call_status == 2) {
                        $status = 'Meeting join link is generated, please click on \'JOIN NOW\' button.';
                        $text_color = 'text-center text-info';
                        } elseif ($item->call_status == 3) {
                        $status = 'Meeting join link is regenerated, please click on \'JOIN NOW\' button.';
                        $text_color = 'text-center text-warning';
                        }
                        }
                        ?>
                        <p>Status :<b class="{{$text_color}}"> <small>{{$status}}</small></b></p>
                        {{-- @endif --}}

                        <p>{!! html_entity_decode($item->description) !!}</p>
                    </div>
                    <div class="callTo">
                        <div class="imput_radio">
                            @if ($item->status==1)
                            @if (!is_null($item->joinURL))
                            <a href="{{$item->joinURL}}" class="btn btn-success' form-control CheckBoxList join-now-btn"
                                target="blank">
                                JOIN NOW
                            </a>
                            @else

                            <button type="submit" class="btn {{$item->id==$item->meeting_roster_id?'btn-danger':'btn-info'}}
                                                form-control remove-btn" name="meeting_{{$key}}" id="meeting_{{$key}}"
                                class="CheckBoxList" data-type="{{encodeC('PatientMeetingRoaster')}}"
                                data-id="{{encodeC($item->id)}}"
                                data-checked="{{$item->id==$item->meeting_roster_id?'0':'1'}}"
                                data-text="{{$item->id==$item->meeting_roster_id?'You want to remove this meeting.':'You\'re interested in this meeting.'}}"
                                onclick=" updateFav(this)">


                                @if ($item->id==$item->meeting_roster_id)
                                Remove
                                <i class="fa fa-times-circle"></i>
                                @else
                                Interested
                                <i class="fa fa-question-circle"></i>
                                @endif
                            </button>
                            @endif
                            @else
                            <!---:-canceled meeting -:--->
                            @if ($item->id==$item->meeting_roster_id)
                            <a href="javascript:void();" class="btn btn-success form-control CheckBoxList join-now-btn"
                                target="blank">
                                JOIN NOW
                            </a>

                            @else
                            <input type="checkbox" name="canceled" id="canceled" class="CheckBoxList" checked readonly
                                disabled />
                            <label for="canceled">This meeting is cancelled</label>
                            @endif

                            @endif



                        </div>

                        @if ($item->status!=0)
                        <a href="{{url('meeting-detail',encodeC($item->id))}}">View Details</a>
                        @endif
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
<script src="{{url('assets/sweet-alert/js')}}/sweetalert2@9.js"></script>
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

    function copyCode(text) {
        let textT = "#input_" + text;
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val($(textT).val()).select();
        document.execCommand("copy");
        $temp.remove();
        $('#copied_' + text).text('Copied');
        $(textT).css({
            "border": "1px solid red",
            "border-radius": "4px",
            "padding": "5px 7px"
        });
        setTimeout(() => {
            $(textT).css("border", "none");
            $('#copied_' + text).text('Copy');
        }, 3000);
    }



    /*function updateFav(fav) {
        const tType = $(fav).data('type');
        const tId = $(fav).data('id');
        // const checked = $(fav).is(":checked") ? '1' : '0';
        const checked = $(fav).data('checked');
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
    }*/

    function updateFav(fav) {

        const text = $(fav).data('text');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: text,
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {

                const tType = $(fav).data('type');
                const tId = $(fav).data('id');
                // const checked = $(fav).is(":checked") ? '1' : '0';
                const checked = $(fav).data('checked');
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

    }

    setInterval(() => {
        location.reload();
    }, 180000);

</script>
@endpush
