@extends('patient.layout.blank')
@section('page_title')
Favorites
@endsection

@section('page_breadcrumb')
<div class="favoriteHead">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h1 class="main-title">Favorites</h1>
            </div>
            <div class="col-12 col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Favorites</li>
                    </ol>
                </nav>
            </div>
            <div class="col-sm-12">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="groups-tab" href="#groups" role="tab" aria-controls="groups"
                            aria-selected="true">Groups</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="topics-tab" href="#topics" role="tab" aria-controls="topics"
                            aria-selected="false">Topics</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="activities-tab" href="#activities" role="tab" aria-controls="activities"
                            aria-selected="false">Activities</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection

@section('page_content')
<div class="favoriteBody">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="groups" role="tabpanel" aria-labelledby="groups-tab">
                        <div class="row">
                            @foreach ($fav['groupMaster'] as $key=>$item)
                            <div class="col-md-12">
                                <div class="meetingCont a-item-center d-block">

                                    <div class="meetingTopics text-justify full-width">




                                        <div class="btn-right-abs imput_radio ">

                                            <button type="submit" class="btn {{$item->id==$item->cheked?'btn-danger':'btn-info'}}
                                                form-control" name="PatientGroup_{{$key}}" id="PatientGroup_{{$key}}"
                                                class="CheckBoxList" data-name="group"
                                                data-type="{{encodeC('PatientGroup')}}" data-id="{{encodeC($item->id)}}"
                                                data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                                                @if($item->id==$item->cheked)
                                                onclick=" removeFav(this)"
                                                @else
                                                onclick=" updateFav(this)"
                                                @endif
                                                >


                                                @if ($item->id==$item->cheked)
                                                Remove
                                                <i class="fa fa-times-circle"></i>
                                                @else
                                                Interested
                                                <i class="fa fa-question-circle"></i>
                                                @endif
                                            </button>


                                            {{-- <input type="checkbox" name="PatientGroup_{{$key}}"
                                            id="PatientGroup_{{$key}}" class="CheckBoxList" data-name="group"
                                            data-type="{{encodeC('PatientGroup')}}" data-id="{{encodeC($item->id)}}"
                                            data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                                            {{$item->id==$item->cheked?'checked':''}} @if ($item->id==$item->cheked)
                                            onclick=" removeFav(this)"
                                            @else
                                            onclick=" updateFav(this)"
                                            @endif />
                                            <label
                                                for="PatientGroup_{{$key}}">{{$item->id==$item->cheked?'Remove':'Interested'}}

                                                @if ($item->id==$item->cheked)
                                                <i class="fa fa-times-circle"></i>
                                                @else
                                                <i class="fa fa-question-circle"></i>
                                                @endif
                                            </label> --}}
                                        </div>

                                        <h3>{{ucfirst($item->name)}}</h3>
                                        <!-- <h5><i class="far fa-clock text-warning"></i> 02:30<span>PM</span></h5> -->
                                        <div class="text show-more-height">
                                            <p>
                                                {!! html_entity_decode($item->description) !!}
                                            </p>
                                        </div>

                                        @if (str_word_count($item->description)>50)
                                        <a href="JavaScript:Void(0);" class="readmore show-more btn btn-warning">Read
                                            More</a>
                                        @endif
                                        {{--                                          
                                        <a href="JavaScript:Void(0);" class="readmore show-more btn btn-warning">Read
                                            More</a> --}}
                                    </div>

                                </div>

                            </div>

                            {{-- <div class="col-md-12">
                                <div class="meetingCont">
                                    <div class="groupCheck">
                                        <input type="checkbox" name="PatientGroup_{{$key}}" id="PatientGroup_{{$key}}"
                            class="CheckBoxList" data-type="{{encodeC('PatientGroup')}}"
                            data-id="{{encodeC($item->id)}}" {{$item->id==$item->cheked?'checked':''}}
                            onclick="updateFav(this)" />
                            <label for="PatientGroup_{{$key}}"></label>
                        </div>
                        <div class="meetingTopics">
                            <h3>{{ucfirst($item->name)}}</h3>

                            <p> {!! html_entity_decode($item->description) !!}</p>
                        </div>
                    </div>
                </div> --}}

                @endforeach

            </div>
        </div>
        <div class="tab-pane fade" id="topics" role="tabpanel" aria-labelledby="topics-tab">
            <div class="row">

                @foreach ($fav['topicMaster'] as $key=>$item)

                <div class="col-md-12">
                    <div class="meetingCont a-item-center d-block">

                        <div class="meetingTopics text-justify full-width">
                            <div class="btn-right-abs imput_radio ">

                                <button type="submit" class="btn {{$item->id==$item->cheked?'btn-danger':'btn-info'}}
                                                form-control CheckBoxList" name="PatientTopic_{{$key}}"
                                    id="PatientTopic_{{$key}}" data-type="{{encodeC('PatientTopic')}}" data-name="topic"
                                    data-id="{{encodeC($item->id)}}" data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                                    @if($item->id==$item->cheked)
                                    onclick=" removeFav(this)"
                                    @else
                                    onclick=" updateFav(this)"
                                    @endif
                                    >


                                    @if ($item->id==$item->cheked)
                                    Remove
                                    <i class="fa fa-times-circle"></i>
                                    @else
                                    Interested
                                    <i class="fa fa-question-circle"></i>
                                    @endif
                                </button>




                                {{-- <input type="checkbox" class="CheckBoxList" name="PatientTopic_{{$key}}"
                                id="PatientTopic_{{$key}}" data-type="{{encodeC('PatientTopic')}}" data-name="topic"
                                data-id="{{encodeC($item->id)}}" data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                                {{$item->id==$item->cheked?'checked':''}} @if ($item->id==$item->cheked)
                                onclick=" removeFav(this)"
                                @else
                                onclick=" updateFav(this)"
                                @endif />
                                <label for="PatientTopic_{{$key}}">{{$item->id==$item->cheked?'Remove':'Interested'}}
                                    @if ($item->id==$item->cheked)
                                    <i class="fa fa-times-circle"></i>
                                    @else
                                    <i class="fa fa-question-circle"></i>
                                    @endif
                                </label> --}}
                            </div>

                            <h3>{{ucfirst($item->name)}}</h3>
                            <!-- <h5><i class="far fa-clock text-warning"></i> 02:30<span>PM</span></h5> -->
                            <div class="text show-more-height">
                                <p>
                                    {!! html_entity_decode($item->description) !!}
                                </p>
                            </div>
                            @if (str_word_count($item->description)>50)
                            <a href="JavaScript:Void(0);" class="readmore show-more btn btn-warning">Read More</a>
                            @endif

                            {{-- <a href="JavaScript:Void(0);" class="readmore show-more btn btn-warning">Read More</a> --}}
                        </div>

                    </div>

                </div>
                {{-- <div class="col-md-12">
                    <div class="meetingCont">
                        <div class="groupCheck">
                            <input type="checkbox" name="PatientTopic_{{$key}}" id="PatientTopic_{{$key}}"
                class="CheckBoxList" data-type="{{encodeC('PatientTopic')}}"
                data-id="{{encodeC($item->id)}}" {{$item->id==$item->cheked?'checked':''}}
                onclick="updateFav(this)" />
                <label for="PatientTopic_{{$key}}"></label>
            </div>
            <div class="meetingTopics">
                <h3>{{ucfirst($item->name)}}</h3>

                <p> {!! html_entity_decode($item->description) !!}</p>
            </div>
        </div>
    </div> --}}

    @endforeach

</div>
</div>
<div class="tab-pane fade" id="activities" role="tabpanel" aria-labelledby="activities-tab">
    <div class="row">
        @foreach ($fav['activityMaster'] as $key=>$item)

        <div class="col-md-12">
            <div class="meetingCont a-item-center d-block">

                <div class="meetingTopics text-justify full-width">
                    <div class="btn-right-abs imput_radio ">

                        <button type="submit" class="btn {{$item->id==$item->cheked?'btn-danger':'btn-info'}}
                                                form-control CheckBoxList" name="PatientActivity_{{$key}}"
                            id="PatientActivity_{{$key}}" data-type="{{encodeC('PatientActivity')}}"
                            data-name="activity" data-id="{{encodeC($item->id)}}"
                            data-checked="{{$item->id==$item->cheked?'0':'1'}}" @if($item->id==$item->cheked)
                            onclick=" removeFav(this)"
                            @else
                            onclick=" updateFav(this)"
                            @endif
                            >


                            @if ($item->id==$item->cheked)
                            Remove
                            <i class="fa fa-times-circle"></i>
                            @else
                            Interested
                            <i class="fa fa-question-circle"></i>
                            @endif
                        </button>



                        {{-- <input type="checkbox" class="CheckBoxList" name="PatientActivity_{{$key}}"
                        id="PatientActivity_{{$key}}" data-type="{{encodeC('PatientActivity')}}"
                        data-name="activity" data-id="{{encodeC($item->id)}}"
                        data-checked="{{$item->id==$item->cheked?'0':'1'}}"
                        {{$item->id==$item->cheked?'checked':''}} @if ($item->id==$item->cheked)
                        onclick=" removeFav(this)"
                        @else
                        onclick=" updateFav(this)"
                        @endif />
                        <label for="PatientActivity_{{$key}}">{{$item->id==$item->cheked?'Remove':'Interested'}}
                            @if ($item->id==$item->cheked)
                            <i class="fa fa-times-circle"></i>
                            @else
                            <i class="fa fa-question-circle"></i>
                            @endif
                        </label> --}}

                    </div>

                    <h3>{{ucfirst($item->name)}}</h3>
                    <!-- <h5><i class="far fa-clock text-warning"></i> 02:30<span>PM</span></h5> -->
                    <div class="text show-more-height">
                        <p>
                            {!! html_entity_decode($item->description) !!}
                        </p>
                    </div>
                    @if (str_word_count($item->description)>50)
                    <a href="JavaScript:Void(0);" class="readmore show-more btn btn-warning">Read More</a>
                    @endif

                    {{-- <a href="JavaScript:Void(0);" class="readmore show-more btn btn-warning">Read More</a> --}}
                </div>

            </div>

        </div>

        {{-- <div class="col-md-12">
            <div class="meetingCont">
                <div class="groupCheck">
                    <input type="checkbox" name="PatientActivity_{{$key}}" id="PatientActivity_{{$key}}"
        class="CheckBoxList" data-type="{{encodeC('PatientActivity')}}" data-id="{{encodeC($item->id)}}"
        {{$item->id==$item->cheked?'checked':''}} onclick="updateFav(this)" />
        <label for="PatientActivity_{{$key}}"></label>
    </div>
    <div class="meetingTopics">
        <h3>{{ucfirst($item->name)}}</h3>

        <p>
            {!! html_entity_decode($item->description) !!}
        </p>
    </div>
</div>
</div> --}}

@endforeach
</div>
</div>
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
<script src="{{url('assets/sweet-alert/js')}}/sweetalert2@9.js"></script>
@endsection
@push('inline_js')
<script>
    $(document).ready(function () {
        $(".nav-tabs a").click(function () {
            $(this).tab('show');
        });

        $('.nav-tabs a').on('shown.bs.tab', function (event) {
            var x = $(event.target).text(); // active tab
            localStorage.setItem('activeTab', x.toLowerCase());
            console.log(x)
        });

        var tabName = localStorage.getItem('activeTab');
        if (tabName) {
            $('.nav-tabs a[href="#' + tabName + '"]').tab('show')
        } else {
            $('.nav-tabs a:first').tab('show')
        }
    });

    function updateFav(fav) {
        const tType = $(fav).data('type');
        const tId = $(fav).data('id');
        // const checked = $(fav).is(":checked") ? '1' : '0';
        const checked = $(fav).data("checked");
        // return false;
        $.ajax({
            type: 'post',
            url: "{{route('favorites')}}",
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

    function removeFav(fav) {
        const favName = $(fav).data('name');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure you want to remove this ' + favName + '?',
            // text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, remove it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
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
                const checked = $(fav).data("checked");
                // return false;
                $.ajax({
                    type: 'post',
                    url: "{{route('favorites')}}",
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
</script>
@endpush