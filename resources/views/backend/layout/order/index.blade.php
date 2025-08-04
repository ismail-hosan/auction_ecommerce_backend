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
@section('title', 'Order List')
@section('content')
    <div class="app-content content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order List</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-4 p-4 card-datatable table-responsive pt-0">
                    <table class="table table-hover" id="data-table">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>User</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Shipping Address</th>
                                <th>Ordered At</th>
                                <th>Items Count</th>
                                <th>Product Type</th>
                                <th>Tax Amount</th>
                                <th>Shipping Amount</th>
                                <th>Platform Fee</th>
                                <th>Seller Amount</th>
                                <th>Payment Info</th>
                                <th>Action</th>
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
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11]
                            }
                        }
                    ],
                    ajax: {
                        url: "{{ route('order.list') }}",
                        type: "get",
                    },
                    columns: [
                        { data: 'order_number', name: 'order_number', orderable: true, searchable: true },
                        { data: 'user', name: 'user.name', orderable: true, searchable: true },
                        { data: 'total_amount', name: 'total_amount', orderable: true, searchable: false },
                        { data: 'status', name: 'status', orderable: true, searchable: true },
                        { data: 'shipping_address', name: 'shipping_address', orderable: false, searchable: true },
                        { data: 'ordered_at', name: 'ordered_at', orderable: true, searchable: false },
                        { data: 'items_count', name: 'items_count', orderable: true, searchable: false },
                        { data: 'product_type', name: 'product_type', orderable: true, searchable: true },
                        { data: 'tax_amount', name: 'tax_amount', orderable: true, searchable: false },
                        { data: 'shipping_amount', name: 'shipping_amount', orderable: true, searchable: false },
                        { data: 'platform_fee', name: 'platform_fee', orderable: true, searchable: false },
                        { data: 'seller_amount', name: 'seller_amount', orderable: true, searchable: false },
                        { data: 'payment_info', name: 'payment_info', orderable: false, searchable: false },
                        { data: 'action', name: 'action', orderable: false, searchable: false }
                    ],
                });
            }
        });
    </script>
@endpush
@endsection