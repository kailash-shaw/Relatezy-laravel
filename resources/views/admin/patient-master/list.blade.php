@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Patient Manager
@endsection

@section('page_heading')

<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Patient Manager
        </h3>
    </div>
    <div class="col-4 col-sm-3 text-right">
        <a href="{{route( 'admin.patient-master.create')}}" class="btn btn-outline-dark mt-2" data-toggle="tooltip"
            data-placement="right" title="Add">
            <i class="fa fa-lg fa-plus-circle "></i>
            Add
        </a>
    </div>
</div>


{{-- 
<div class="col-md-6 mt-2">
    <h1>
        Patient Manager
    </h1>
    <a href="{{route( 'admin.patient-master.create')}}" class="btn btn-sm btn-outline-dark" data-toggle="tooltip"
data-placement="right" title="Add">
<i class="fa fa-plus-circle "></i>
Add
</a>
</div> --}}

@endsection


@section('content')

<div class="card mb-4">
    <div class="card-header">
        <form method="POST" id="search-form" class="form-inline1" role="form">

            <div class="form-group1 row ">
                <div class="form-group mb-2 col-sm-6 col-md-4 col-lg-4">
                    <label for="title"> Name : </label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Search Name">
                </div>

                <div class="form-group mb-2 col-sm-6 col-md-4 col-lg-4">
                    <label for="title"> Group : </label>
                    {!! Form::select('groupMaster', [''=>'select']+$groupMaster, null, ['class' =>
                    'default-select2 form-control','id'=>'groupMaster',
                    'data-placeholder'=>'Select Group'])
                    !!}
                </div>

                <div class="form-group mb-2 col-sm-6 col-md-4 col-lg-4 ">
                    <label for="title"> Topic : </label>
                    {!! Form::select('topicMaster', [''=>'select']+$topicMaster, null, ['class' =>
                    'default-select2
                    form-control','id'=>'topicMaster',
                    'data-placeholder'=>'Select Topic'])
                    !!}
                </div>

                <div class="form-group mb-2 col-sm-6 col-md-4 col-lg-4">
                    <label for="title"> Activity : </label>
                    {!! Form::select('activityMaster', [''=>'select']+$activityMaster, null,
                    ['class' =>'default-select2 form-control',
                    'id'=>'activityMaster',

                    'data-placeholder'=>'Select Activity'])
                    !!}
                </div>
                <div class="form-group mb-2 col-sm-6 col-md-4 col-lg-4 pull-right">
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
            <table class="table table-bordered dataTable no-footer" id="patientMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="1%">SL</th>
                        <th class="text-nowrap">Name</th>
                        <th class="text-nowrap">DOB</th>
                        <th class="text-nowrap">Group List</th>
                        <th class="text-nowrap">Topic List</th>
                        <th class="text-nowrap">Activity List</th>
                        <th class="text-nowrap">Signup Date</th>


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
@endsection

@section('inline_js_cdn')
<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>
@endsection



@push('inline_js')
<!--:- add js code -:---->
<script type="text/javascript">
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();

        // $('#groupMaster,#topicMaster,#activityMaster').selectpicker();
        $('#groupMaster,#topicMaster,#activityMaster').select2({
            allowClear: true
        });

    });


    // $(function () {
    var oTable = $('#patientMaster').DataTable({
        processing: true,
        serverSide: true,
        bFilter: false,
        dom: "<'row'<'col-sm-3'l><'col-sm-3'f><'col-sm-6'p>>" + "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        language: {
            "emptyTable": "No data available in table.",
            "zeroRecords": "No matching records found."
        },
        pageLength: 25,
        order: [
            // [0, 'desc'],

        ],
        columnDefs: [{
            'orderable': false,
            'targets': [0, 3, 4, 5]
        }],
        ajax: {
            url: '{{route("admin.patient-master.index")}}?ajaxData=1',
            data: function (d) {
                d.name = $('input[name=name]').val();
                d.signup_date = $('input[name=signup_date]').val();
                d.group = $('#groupMaster option:selected').val();
                d.topic = $('#topicMaster option:selected').val();
                d.activity = $('#activityMaster option:selected').val();
            }
        },

        columns: [{
                data: 'DT_RowIndex',
                name: 'patient_masters.id',
                orderable: false,
                searchable: false
            },
            {
                data: 'name',
                name: 'name'
            },
            {
                data: 'DOB',
                name: 'DOB'
            },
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
            {
                data: 'created_at',
                name: 'created_at'
            },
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
    // });

    $('#search-form').on('submit', function (e) {
        oTable.draw();
        e.preventDefault();

    });

    $("#reset").click(function () {
        $('input[name=name]').val('');
        $("#groupMaster,#topicMaster,#activityMaster").val('');
        $('#groupMaster,#topicMaster,#activityMaster').trigger('change');

        oTable.draw();

        // oTable.search('')
        //     .columns().search('')
        //     .draw();

        // refreshDataTable();
    });


    function destroyCategory(id) {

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
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        }).then((result) => {
            if (result.value) {
                const csrf_token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: 'DELETE',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (data) => {
                        swalWithBootstrapButtons.fire(
                            'Deleted!',
                            `You've successfully deleted the patient.`,
                            'success'
                        )
                        refreshDataTable()
                    }
                })
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                //     'Cancelled',
                //     'Your imaginary file is safe :)',
                //     'error'
                // )
            }
        })


    };


    function refreshDataTable() {
        $('#patientMaster').DataTable().ajax.reload();
    }

</script>
@endpush
