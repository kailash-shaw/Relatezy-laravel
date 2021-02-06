@extends('moderator.layout.blank')

@section('page_title')
Meeting List
@endsection

@section('page_heading')

<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Meeting List
        </h3>
    </div>
</div>


@endsection


@section('content')

<div class="card mb-4">
    <div class="card-header">
        <form method="POST" id="search-form" class="form-inline1" role="form">
            <div class="form-group1 row ">
                <div class="form-group mb-2 col-sm-4 col-md-4 col-lg-3">
                    <label for="title"> Title : </label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="">
                </div>
                <div class="form-group mb-2 col-sm-4 col-md-4 col-lg-3">

                    <label for="meetingDateFrom">Meeting From Date :</label>
                    {!! Form::text('meetingDateFrom', null,
                    ['class' => 'form-control m-b-5','placeholder'=>'','id'=>'meetingDateFrom',
                    ])
                    !!}

                </div>
                <div class="form-group mb-2 col-sm-4 col-md-4 col-lg-3">

                    <label for="meetingDateTo">Meeting To Date:</label>
                    {!! Form::text('meetingDateTo', null,
                    ['class' => 'form-control m-b-5','placeholder'=>'','id'=>'meetingDateTo',
                    ])
                    !!}
                </div>

                <div class="form-group mb-2 col-sm-4 col-md-4 col-lg-3">
                    <label for="groupMaster">Group :</label>
                    {!! Form::select('groupMaster', [''=>'select']+$groupMaster, null, ['class' =>
                    'default-select2 form-control','id'=>'groupMaster',
                    'data-placeholder'=>'Select Group'])
                    !!}
                </div>
                <div class="form-group mb-2 col-sm-4 col-md-4 col-lg-3">
                    <label for="topicMaster">Topic :</label>

                    {!! Form::select('topicMaster', [''=>'select']+$topicMaster, null, ['class' =>
                    'default-select2
                    form-control','id'=>'topicMaster',
                    'data-placeholder'=>'Select Topic'])
                    !!}
                </div>
                <div class="form-group mb-2 col-sm-4 col-md-4 col-lg-3">
                    <label for="activityMaster">Activity :</label>

                    {!! Form::select('activityMaster', [''=>'select']+$activityMaster, null,
                    ['class' =>'default-select2 form-control',
                    'id'=>'activityMaster',

                    'data-placeholder'=>'Select Activity'])!!}
                </div>
                <div class="form-group mb-2 col-sm-6 col-md-4 col-lg-3">
                    <label for="">&nbsp;</label>
                    <div class="">
                        <button type="submit" class="btn btn-primary m-r-5">
                            <i class="fa fa-search "></i>
                        </button>

                        <button type="submit" class="btn  btn-info m-r-5" id="reset">
                            <i class="fa fa-times-circle "></i>
                        </button>
                    </div>
                </div>

            </div>
        </form>



    </div>
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered" id="patientMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10px">SL</th>
                        <th class="text-nowrap">Title</th>
                        <th class="text-nowrap">Meeting Time/Status</th>
                        {{-- <th class="text-nowrap">Moderator Name</th> --}}
                        <th class="text-nowrap">Group List</th>
                        <th class="text-nowrap">Topic List</th>
                        <th class="text-nowrap">Activity List</th>


                        {{-- <th width="70px" class="text-nowrap dt-status text-center">Status</th> --}}
                        <th width="80px" class="text-nowrap dt-action text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


@section('inline_css_cdn')
<link href="{{url('assets')}}/select2-bootstrap//css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{url('assets/DateTimePicker')}}/build/css/bootstrap-datetimepicker.min.css">
@endsection

@section('inline_js_cdn')
<script src="{{url('assets/popper')}}/js/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="{{url('assets/moment/')}}/js/moment.min.js" type="text/javascript"></script>

<script src="{{url('assets/DateTimePicker')}}/build/js/bootstrap-datetimepicker.min.js"></script>

<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>




@endsection

@push('inline_js')
<!--:- add js code -:---->
<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
        $('#meetingDateFrom,#meetingDateTo').datetimepicker({
            format: 'M/D/Y',
            toolbarPlacement: 'bottom',
            showClose: true,
            showClear: true
        });
        $('#moderatorMaster,#groupMaster,#topicMaster,#activityMaster').select2({
            allowClear: true
        });


    });

    var oTable = $('#patientMaster').DataTable({
        processing: true,
        serverSide: true,
        bFilter: false,
        language: {
            "emptyTable": "No data available in table.",
            "zeroRecords": "No matching records found."
        },

        dom: "<'row'<'col-sm-3'l><'col-sm-3'f><'col-sm-6'p>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            method: 'post',
            url: '{{route("moderator.meetingList")}}?ajaxData=1',
            data: function (d) {
                d.title = $('input[name=title]').val();
                d.meetingDateFrom = $('input[name=meetingDateFrom]').val();
                d.meetingDateTo = $('input[name=meetingDateTo]').val();

                // d.moderator = $('#moderatorMaster option:selected').val();
                d.group = $('#groupMaster option:selected').val();
                d.topic = $('#topicMaster option:selected').val();
                d.activity = $('#activityMaster option:selected').val();
            }
        },
        "order": [
            // [0, 'desc'],

        ],
        // "lengthMenu": [
        //     [10, 20, 50, 100, 150],
        //     [10, 20, 50, 100, 150]
        // ],
        "pageLength": 25,
        "columnDefs": [{
            'orderable': false,
            'targets': [0, 4, 3, 5]
        }],
        columns: [{
                data: 'DT_RowIndex',
                name: 'meeting_rosters.id',
                orderable: false,
                searchable: false
            },
            {
                data: 'title',
                name: 'title'
            },
            {
                data: 'datetime',
                name: 'datetime'
            },
            // {
            //     data: 'moderator',
            //     name: 'getModeratorMaster.name'
            // },
            {
                data: 'group',
                name: 'getGroupMaster.name'
            },

            {
                data: 'topic',
                name: 'getTopicMaster.name'
            },
            {
                data: 'activity',
                name: 'getActivityMaster.name'
            },


            // {
            //     data: 'status',
            //     name: 'status'
            // },

            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }

        ],
        fnDrawCallback: function () {
            if ($(this).find('.dataTables_empty').length == 1) {
                $('th').hide();
                $('#patientMaster_info').hide();
                $('.dataTables_paginate').hide();
                $('.dataTables_empty').css({
                    "border-top": "1px solid #111"
                });

            } else {
                $('th').show();
                $('#patientMaster_info').show();
                $('.dataTables_paginate').show();
            }
        }
    });



    $('#search-form').on('submit', function (e) {
        oTable.draw();
        e.preventDefault();

    });

    $("#reset").click(function () {
        $('input[name=title]').val('');
        $('input[name=meetingDateFrom]').val('');

        $('#moderatorMaster,#groupMaster,#topicMaster,#activityMaster').val('');
        $('#moderatorMaster,#groupMaster,#topicMaster,#activityMaster').trigger('change');


        oTable.draw();

        // oTable.search('')
        // .columns().search('')
        // .draw();

        // refreshDataTable();
    });


    function joinMeeting(id) {

        const meeting_url = $(id).data('href');
        const meeting_text = $(id).data('text');
        const attendance = $(id).data('attendance');

        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: meeting_text,
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-video"></i> Yes',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {
                const csrf_token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: 'post',
                    url: attendance,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (data) => {
                        window.open(meeting_url, '_blank');
                    }
                })

            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                //
            }
        })


    };

    function addMeetingLink(id) {

        const meeting_url = $(id).data('href');
        const meeting_text = $(id).data('text');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: meeting_text,
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-link"></i> Yes',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {
                window.location.href = meeting_url;
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                //
            }
        })


    };

    function cancelMeeting(id) {

        const delete_url = $(id).data('href');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: "You want to cancel this meeting.",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-stop-circle"></i> Yes',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {
                const csrf_token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: 'post',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (data) => {
                        swalWithBootstrapButtons.fire(
                            data.title,
                            data.message,
                            data.type
                        )
                        refreshDataTable()
                    }
                })
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                //
            }
        })


    };

    function endMeeting(id) {

        const delete_url = $(id).data('href');
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
            title: 'Are you sure?',
            text: "You want to end this meeting!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-hourglass-end"></i> Yes',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {
                const csrf_token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: 'post',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (data) => {
                        swalWithBootstrapButtons.fire(
                            data.title,
                            data.message,
                            data.type
                        )
                        refreshDataTable()
                    }
                })
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                //
            }
        })


    };



    function refreshDataTable() {
        $('#patientMaster').DataTable().ajax.reload();
    }


    setInterval(() => {
        location.reload();
    }, 300000);

</script>
@endpush
