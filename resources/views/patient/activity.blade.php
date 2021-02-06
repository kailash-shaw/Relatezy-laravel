@extends('patient.layout.blank')
@section('page_title')
Activities
@endsection

@section('page_breadcrumb')
<div class="filterBar">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h1 class="main-title">Activities</h1>
            </div>
            <div class="col-12 col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Activities</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_content')
<div class="meetingBody">
    <div class="container">
        <div class="row">

            @foreach ($fav['activityMaster'] as $key=>$item)
            <div class="col-md-12">
                <div class="meetingCont a-item-center d-block">

                    <div class="meetingTopics text-justify full-width">
                        <div class="btn-right-abs imput_radio ">
                            <input type="checkbox" name="PatientActivity_{{$key}}" id="PatientActivity_{{$key}}"
                                class="CheckBoxList" data-type="{{encodeC('PatientActivity')}}"
                                data-id="{{encodeC($item->id)}}" {{$item->id==$item->cheked?'readonly disabled':''}}
                                {{$item->id==$item->cheked?'checked':''}} onclick="updateFav(this)" />
                            <label for="PatientActivity_{{$key}}">{{$item->id==$item->cheked?'Interested':'Interested'}}
                                @if ($item->id==$item->cheked)
                                <i class="fa fa-check-circle"></i>
                                @else
                                <i class="fa fa-question-circle"></i>
                                @endif
                            </label>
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
                    </div>

                </div>

            </div>

            @endforeach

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
    function updateFav(fav) {
        const tType = $(fav).data('type');
        const tId = $(fav).data('id');
        // const checked = $(fav).is(":checked") ? '1' : '0';
        const checked = '1';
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

</script>
@endpush
