@extends('patient.layout.blank')

@section('page_title')
Home
@endsection

@section('page_content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="meetingHead">
                <h1>Select Your Meeting</h1>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-sm-12">
            <div class="homeCont">
                <ul>
                    <li>
                        <a href="{{url('groups')}}">
                            <img src="{{url('frontend_patients')}}/images/groups.png" class="img-fluid" />
                            <h4>Groups</h4>
                        </a>
                    </li>
                    <li>
                        <a href="{{url('topics')}}">
                            <img src="{{url('frontend_patients')}}/images/topics.png" class="img-fluid" />
                            <h4>Topics</h4>
                        </a>
                    </li>
                    <li>
                        <a href="{{url('activities')}}">
                            <img src="{{url('frontend_patients')}}/images/activities.png" class="img-fluid" />
                            <h4>Activities</h4>
                        </a>
                    </li>

                    <li>
                        <a href="{{url('meetings')}}?first=1">
                            <img src="{{url('frontend_patients')}}/images/meetings.png" class="img-fluid" />
                            <h4>Meetings</h4>
                        </a>
                    </li>
                </ul>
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

@endpush
