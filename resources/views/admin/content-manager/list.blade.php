@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Content Manager
@endsection

@section('page_heading')
<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Content Manager
        </h3>
    </div>
    <div class="col-4 col-sm-3 text-right"><a data-toggle="tooltip" data-placement="right" title="Add"
            href="{{route('admin.content-manager.create')}}" class="btn btn-outline-dark mt-2">
            <i class="fa fa-lg fa-plus-circle "></i> Add
        </a>
    </div>
</div>
@endsection


@section('content')

<div class="card mb-4">

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered" id="groupMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10px">SL</th>
                        <th class="text-nowrap">Tite</th>
                        {{-- <th class="text-nowrap">Desciption</th> --}}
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
                url: '{{route("admin.content-manager.index")}}?ajaxData=1',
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
                'targets': [0, 3]
            }],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'content_managers.id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'title',
                    name: 'title'
                },
                // {
                //     data: 'description',
                //     name: 'description',
                // orderable: false,
                // searchable: false
                // },
                {
                    data: 'status',
                    name: 'status'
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
                            `You've successfully deleted the content.`,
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
        $('#groupMaster').DataTable().ajax.reload();
    }

</script>
@endpush
