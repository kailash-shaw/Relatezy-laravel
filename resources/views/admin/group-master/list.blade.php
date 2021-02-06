@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Group Manager
@endsection

@section('page_heading')

<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Group Manager
        </h3>
    </div>
    <div class="col-4 col-sm-3 text-right"><a data-toggle="tooltip" data-placement="right" title="Add"
            href="{{route('admin.group-master.create')}}" class="btn btn-outline-dark mt-2">
            <i class="fa fa-lg fa-plus-circle "></i> Add
        </a>
    </div>
</div>


@endsection


@section('content')

<div class="card mb-4">
    {{-- <div class="card-header">
       

    </div> --}}
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered dataTable no-footer" id="groupMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10px">SL</th>
                        <th class="text-nowrap">Group Name</th>
                        <th class="text-nowrap">Parent Group Name</th>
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
    $(function () {
        $('#groupMaster').DataTable({
            processing: true,
            serverSide: true,
            language: {
                "emptyTable": "No data available in table.",
                "zeroRecords": "No matching records found."
            },
            ajax: {
                url: '{{route("admin.group-master.index")}}?ajaxData=1',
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
                    name: 'gm1.id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'gm1.name'
                },
                {
                    data: 'parent_name',
                    name: 'gm2.name'
                },
                {
                    data: 'ordering',
                    name: 'gm1.ordering'
                },
                {
                    data: 'status',
                    name: 'gm1.status'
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
                    $('#groupMaster_info').hide();
                    $('#groupMaster_paginate').hide();
                    $('.dataTables_empty').css({
                        "border-top": "1px solid #111"
                    });

                } else {
                    $('th').show();
                    $('#groupMaster_info').show();
                    $('#groupMaster_paginate').show();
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
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i>  No, cancel!',
            reverseButtons: true,
            background: '#fff  ',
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
                                `You've successfully deleted the group.`,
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
                    if (data.status == '1') {
                        refreshDataTable();
                    }
                }
            })
        } else {
            $(id).val(old_order);
            $(id).focus();
            return false;
        }

    };


    function refreshDataTable() {
        $('#groupMaster').DataTable().ajax.reload();
    }

</script>
@endpush
