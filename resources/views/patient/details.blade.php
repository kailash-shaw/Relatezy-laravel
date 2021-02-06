@extends('patient.layout.blank')

@section('page_title')
Details
@endsection

@section('page_content')
<div class="container">
    <div class="row">


        <div class="col-md-12">
            <div class="detailsCont">
                <h1>{{ ucfirst($data->title)}}</h1>
                <ul>
                    <li>
                        <h6><i class="far fa-calendar-alt"></i> Date</h6><span>:</span>
                        {{date('jS m, Y', strtotime($data->datetime))}}
                    </li>
                    <li>
                        <h6><i class="far fa-clock"></i> Time</h6><span>:</span>
                        {{date('h:i A', strtotime($data->datetime))}}
                    </li>
                    <li>
                        <h6><i class="far fa-user"></i> Moderator Name</h6><span>:</span><a href="#" data-toggle="modal"
                            data-target="#coachModal">{{$data->getModeratorMaster->name}}</a>
                    </li>
                </ul>
                <p>
                    {!! html_entity_decode($data->description) !!}
                </p>
                <ul class="tagLink">

                    @foreach ($data->getGroupMaster as $item)
                    <li>
                        {{-- <a href="{{url('group',encodeC($item->id))}}">{{$item->name}}</a> --}}
                        <a href="javascript:void(0)">{{$item->name}}</a>
                    </li>
                    @endforeach
                    @foreach ($data->getTopicMaster as $item)
                    <li>
                        {{-- <a href="{{url('topic-detail',encodeC($item->id))}}">{{$item->name}}</a> --}}
                        <a href="javascript:void(0)">{{$item->name}}</a>
                    </li>
                    @endforeach
                    @foreach ($data->getActivityMaster as $item)
                    <li>
                        {{-- <a href="{{url('activity-detail',encodeC($item->id))}}">{{$item->name}}</a> --}}
                        <a href="javascript:void(0)">{{$item->name}}</a>
                    </li>
                    @endforeach

                </ul>
                @if (!is_null($data->joinURL))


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

                        <input type="text" readonly name="meeting_code" id="input_{{$data->meeting_code}}"
                            value="{{$data->meeting_code}}" style="border: none; width: 100%; max-width: 150px;
                                color:#ed1574;"> </div>
                    <div style="width: 150px">
                        <strong class="btn btn-sm btn-success" onclick="copyCode('{{$data->meeting_code}}')"><i
                                class="fas fa-copy"></i>
                            <b id="copied_{{$data->meeting_code}}">Copy</b>
                        </strong></div>
                </div>





                <a href="{{$data->joinURL}}" class="joinNow" target="blank">
                    JOIN NOW
                </a>
                @endif
                <a onclick="return window.history.back();" class="btn-back">Back</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="coachModal" tabindex="-1" role="dialog" aria-labelledby="coachModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5><strong>{{$data->getModeratorMaster->name}}</strong></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="insHead">
                    <div class="insImg">
                        <img src=" {{is_null($data->getModeratorMaster->pic) ? url('frontend_patients/images/ins-pic.jpg') : url('uploads/moderator/preview', $data->getModeratorMaster->pic)}}"
                            class="img-fluid" />
                    </div>
                    <div class="insInfo">
                        <ul>
                            <!-- <li><strong>Name:</strong> Adams Smith</li> -->
                            <li><strong>Email:</strong> {{$data->getModeratorMaster->email}}</li>
                            <li><strong>Phone:</strong> {{$data->getModeratorMaster->phone1}}</li>
                        </ul>
                        <p>
                            {!!$data->getModeratorMaster->bio!!}
                        </p>
                    </div>
                </div>
                <div class="insDetails">
                    <!-- <p>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur accumsan volutpat ex. Proin ex arcu, mollis nec mauris sed, fermentum vestibulum ligula. Maecenas lacinia elit ultrices, molestie erat ut, tristique ligula. Donec pellentesque tellus erat,
                                    non pulvinar enim elementum in. Pellentesque consectetur lorem sit amet magna accumsan sodales.
                                </p> -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@section('extra_css_cdn')

@endsection

@push('inline_css')

@endpush


@section('extra_js_cdn')

@endsection
@push('inline_js')
<script>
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

</script>
@endpush
