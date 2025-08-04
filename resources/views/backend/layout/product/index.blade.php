@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('backend/assets/datatable/css/datatables.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        .topMinusAndRight {
            top: -12px;
            right: -8px;
        }

        .badge {
            font-size: 0.85em;
            padding: 0.5em 0.75em;
            border-radius: 0.25rem;
        }
    </style>
@endpush
@section('title', 'Product List')
@section('content')
    <div class="app-content content ">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Product List</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-4 p-4 card-datatable table-responsive pt-0">
                    <table class="table table-hover" id="data-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Shipping Cost</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Auction End Date & Time</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="{{ asset('backend/assets/datatable/js/datatables.min.js') }}"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function () {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    }
                });

                if (!$.fn.DataTable.isDataTable('#data-table')) {
                    let dTable = $('#data-table').DataTable({
                        order: [],
                        lengthMenu: [
                            [25, 50, 100, 200, 500, -1],
                            [25, 50, 100, 200, 500, "All"]
                        ],
                        processing: true,
                        responsive: true,
                        serverSide: true,
                        language: {
                            processing: `<div class="text-center">
                                                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                </div>`,
                        },
                        scroller: {
                            loadingIndicator: false
                        },
                        pagingType: "full_numbers",
                        dom: "<'row justify-content-between table-topbar'<'col-md-9 col-sm-9 px-0'l><'col-md-1 col-sm-1 row text-end px-0'B><'col-md-2 col-sm-2 px-0'f>>tipr",
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: '<i class="fas fa-file-excel"></i>',
                                titleAttr: 'Export to Excel',
                                className: 'btn btn-success rounded',
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6, 7, 8]
                                }
                            }
                        ],
                        ajax: {
                            url: "{{ route('admin.product.index') }}",
                            type: "get",
                        },
                        columns: [
                            {
                                data: 'image',
                                name: 'image',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'title',
                                name: 'title',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'category',
                                name: 'category',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'user',
                                name: 'user',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'type',
                                name: 'type',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'shipping_cost',
                                name: 'shipping_cost',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'price',
                                name: 'price',
                                orderable: true,
                                searchable: false
                            },
                            {
                                data: 'stock',
                                name: 'stock',
                                orderable: true,
                                searchable: false
                            },
                            {
                                data: 'auction_end',
                                name: 'auction_end_at',
                                orderable: true,
                                searchable: false
                            },
                        ],
                    });
                }
            });
        </script>
    @endpush
@endsection