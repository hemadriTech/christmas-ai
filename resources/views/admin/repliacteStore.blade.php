@extends("admin.include.dashboard")
@section('title', 'Prompt')
@section('breadcrumbs', 'Prompt')
@section('page', 'Prompt')
@section('container')

<style>
    .cancel-btn {
        margin-left: 60%;
    }


    table.dataTable {
        width: 100%;
    }

    table.dataTable th,
    table.dataTable td {
        white-space: normal;
        text-wrap: balance !important;
    }
</style>

<table class="table nowrap repliacte-store-data-table ytable" id="repliacte-store-data-table">
    <thead>
        <tr>
            <th style="width:1% !important">No</th>
            <th style="width:1% !important">Result Type</th>
            <th style="width:1% !important">Image</th>
            <th style="width:1% !important">Output</th>
            <th style="width:1% !important">Country</th>
            <th style="width:1% !important">Device</th>
            <th style="width:1% !important">Status</th>
            <th style="width:1% !important">Action</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<div style="text-align: right; margin-top: 20px;">
    <p style="background-color: #ffffff; font-size:17px; display: inline-block; width: 20px; border: 1px solid black;">&nbsp;</p> In Queue &nbsp;
    <p style="background-color: #FFFACD; font-size:17px; display: inline-block; width: 20px; border: 1px solid black;">&nbsp;</p> Processing &nbsp;
    <p style="background-color: #b6de86; font-size:17px; display: inline-block; width: 20px; border: 1px solid black;">&nbsp;</p> Completed &nbsp;
    <p style="background-color: #ffd3d3; font-size:17px; display: inline-block; width: 20px; border: 1px solid black;">&nbsp;</p> Error &nbsp;
    <p style="background-color: #FFC107; font-size:17px; display: inline-block; width: 20px; border: 1px solid black;">&nbsp;</p> Cancelled &nbsp;
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {

        let url = window.location.pathname; // Get current path
        let type = url.split('/').pop(); // Extract type

        var table = $('.ytable').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: {
                url: "{{ route('replicate-store', ['type' => ':type']) }}".replace(':type', type),
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    width: "1%"
                },
                {
                    data: 'result_type',
                    name: 'result_type',
                    width: '200px'
                },
                {
                    data: 'image',
                    name: 'image',
                    orderable: false,
                    width: "10%"
                },
                {
                    data: 'output_1',
                    name: 'output_1',
                    orderable: false,
                    width: "10%"
                },
                {
                    data: 'country_name',
                    name: 'country_name',
                    orderable: false,
                    width: "10%"
                },
                {
                    data: 'device_name',
                    name: 'device_name',
                    orderable: false,
                    width: "10%"
                },
                {
                    data: 'status',
                    name: 'status',
                    width: "10%"
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: true,
                    width: "10%"
                }
            ],
            rowCallback: function(row, data) {
                // Color coding rows based on process status
                if (data['process_status'] == "0") {
                    $(row).css('background-color', '#ffffff');
                } else if (data['process_status'] == "1") {
                    $(row).css('background-color', '#FFFACD');
                } else if (data['process_status'] == "2") {
                    $(row).css('background-color', '#b6de86');
                } else if (data['process_status'] == "-1") {
                    $(row).css('background-color', '#ffd3d3');
                } else if (data['process_status'] == "-2") {
                    $(row).css('background-color', '#FFC107');
                }
            }
        });

        // Delete prompt functionality
        $(document).on('click', '.deleteStore', function(e) {
            var btnVal = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete the Owner?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = "{{route('store.delete')}}/" + btnVal;
                    $.ajax({
                        type: "GET",
                        url: url,
                        success: function(response) {
                            console.log('success');
                            location.reload();
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                }
            })
        });

    });
</script>
@endsection