@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Activity Manager
@endsection

@section('page_heading')

<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Activity Manager
        </h3>
    </div>
    <div class="col-4 col-sm-3 text-right"><a data-toggle="tooltip" data-placement="right" title="Add"
            href="{{route('admin.activity-master.create')}}" class="btn btn-outline-dark mt-3">
            <i class="fa fa-lg fa-plus-circle "></i> Add
        </a>
    </div>
</div>
@endsection


@section('content')

<div class="card mb-4">

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered dataTable no-footer" id="activityMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10px">SL</th>
                        <th class="text-nowrap">Activity Name</th>
                        <th class="text-nowrap">Parent Activity Name</th>
                        <th width="70px" class="text-nowrap dt-action ">Sequence No.</th>
                        <th width="70px" class="text-nowrap dt-status text-center">Status</th>
                        <th width="80px" class="text-nowrap dt-action text-center">Action</th>
                    </tr>
                </thead>

                <tbody></tbody>

            </table>
        </div>
    </div>
</div>
@endsection


@push('inline_js')
<!--:- add js code -:---->
<script>
    // $(document).ready(function () {
    //     $('.dataTables_filter input[type="search"]').css({
    //         'width': '500px',
    //         'display': 'inline-block'
    //     });
    // });

    $(function () {

        $('#activityMaster').DataTable({
            processing: true,
            serverSide: true,
            language: {
                "emptyTable": "No data available in table.",
                "zeroRecords": "No matching records found."
            },
            ajax: {
                url: '{{route("admin.activity-master.index")}}?ajaxData=1',
                method: 'get',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
            "pageLength": 25,
            "order": [
                // [0, 'desc'],

            ],
            "columnDefs": [{
                'orderable': false,
                'targets': [0, 4]
            }],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'am1.id',
                    // orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'am1.name'
                },
                {
                    data: 'parent_name',
                    name: 'am2.name'
                },
                {
                    data: 'ordering',
                    name: 'am1.ordering'
                },
                {
                    data: 'status',
                    name: 'am1.status'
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
                    $('#activityMaster_info').hide();
                    $('#activityMaster_paginate').hide();
                    $('.dataTables_empty').css({
                        "border-top": "1px solid #111"
                    });

                } else {
                    $('th').show();
                    $('#activityMaster_info').show();
                    $('#activityMaster_paginate').show();
                }
            }
        });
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
                        console.log(data);
                        if (data.status == 1) {
                            swalWithBootstrapButtons.fire(
                                'Deleted!',
                                `You've successfully deleted the activity.`,
                                'success'
                            )
                            refreshDataTable()
                        } else {
                            swalWithBootstrapButtons.fire(
                                data.title,
                                data.message,
                                data.type
                            )
                        }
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
        $('#activityMaster').DataTable().ajax.reload();
    }

    function updateOrder(id) {

        const order_id = $(id).val();
        const old_order = $(id).data('ordering');

        if (order_id.length > 0) {
            const ordering_url = $(id).data('href');
            $.ajax({
                type: 'get',
                url: ordering_url,
                data: {
                    order_num: order_id
                },
                cache: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: (data) => {
                    refreshDataTable();
                }
            })
        } else {
            $(id).val(old_order);
            $(id).focus();
            return false;
        }

    };

</script>
@endpush
