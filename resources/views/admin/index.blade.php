@extends('admin.layout.blank')

@section('inline_css_cdn')

@endsection


@push('inline_css')

@endpush

@section('page_title')
Dashboard
@endsection

@section('page_heading')
{{-- <h1 class="mt-4">
    Dashboard
</h1> --}}

@endsection


@section('content')

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-outline-primary mb-4">

            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        {{-- <strong>Total</strong> --}}
                        <h5>Number of Groups</h5>
                    </div>
                    <div class="col-5 text-right">
                        <h2 class="text-danger">{{$data['groupMaster']}}</h2>
                    </div>
                </div>

            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small  stretched-link" href="{{route('admin.group-master.index')}}">View Details</a>
                <div class="small "><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-outline-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        {{-- <strong>Total</strong> --}}
                        <h5>Number of Topics</h5>
                    </div>
                    <div class="col-5 text-right">
                        <h2 class="text-danger">{{$data['topicMaster']}}</h2>
                    </div>
                </div>

            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small  stretched-link" href="{{route('admin.topic-master.index')}}">View
                    Details</a>
                <div class="small "><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-outline-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        {{-- <strong>Total</strong> --}}
                        <h5>Number of Activities</h5>
                    </div>
                    <div class="col-5 text-right">
                        <h2 class="text-danger">{{$data['activityMaster']}}</h2>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small  stretched-link" href="{{route('admin.activity-master.index')}}">View
                    Details</a>
                <div class="small "><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-outline-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        {{-- <strong>Total</strong> --}}
                        <h5>Number of Moderators</h5>
                    </div>
                    <div class="col-5 text-right">
                        <h2 class="text-danger">{{$data['moderatorMaster']}}</h2>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small   stretched-link" href="{{route('admin.moderator-master.index')}}">View
                    Details</a>
                <div class="small "><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-outline-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        {{-- <strong>Total</strong> --}}
                        <h5>Number of Patients</h5>
                    </div>
                    <div class="col-5 text-right">
                        <h2 class="text-danger">{{ $data['patientMaster']}}</h2>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small  stretched-link" href="{{route('admin.patient-master.index')}}">View
                    Details</a>
                <div class="small "><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-outline-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-7">
                        {{-- <strong>Total</strong> --}}
                        <h5>Number of Meetings</h5>
                    </div>
                    <div class="col-5 text-right">
                        <h2 class="text-danger">{{$data['meetingRoster']}}</h2>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small  stretched-link" href="{{route('admin.meeting-manager.index')}}">View
                    Details</a>
                <div class="small "><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('inline_js_cdn')

@endsection


@push('inline_js')

@endpush
