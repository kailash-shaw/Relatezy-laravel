@extends('patient.layout.blank')
@section('page_title')
Groups
@endsection

@section('page_breadcrumb')
<div class="filterBar">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h1 class="main-title">Groups</h1>
            </div>
            <div class="col-12 col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Group</li>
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

        @foreach ($fav['groupMaster'] as $key=>$item)
        <div class="col-md-12">
            <div class="meetingCont">

                <div class="meetingTopics">
                    <h3>{{ucfirst($item->name)}}</h3>
                    <!-- <h5><i class="far fa-clock text-warning"></i> 02:30<span>PM</span></h5> -->
                    <p>
                        {!! html_entity_decode($item->description) !!}
                    </p>
                </div>
                <div class="callTo">
                    <div class="imput_radio">
                        <input type="checkbox" name="checkbox" id="checkbox1">
                        <label for="checkbox1">Join Now</label>
                    </div>
                    <a href="details.html">View Details</a>
                </div>
            </div>

        </div>

        @endforeach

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

@endpush
