@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('backend/assets/datatable/css/datatables.min.css') }}">
    <style>
        .topMinusAndRight {
            top: -12px;
            right: -8px;
        }
    </style>
@endpush
@section('title', 'Product List')
@section('content')
    <div class="app-content content ">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Product List</h3>
                {{-- <div>
                    <button type='button' style='min-width: 115px;' class='btn btn-danger delete_btn d-none'
                        onclick='multi_delete()'>Bulk Delete</button>
                    <a href="{{ route('admin.product.create') }}" class="btn btn-primary" type="button">
                        <span>Add Product</span>
                    </a>
                </div> --}}
            </div>
            <div class="card-body">
                <div class="table-responsive mt-4 p-4 card-datatable table-responsive pt-0">
                    <table class="table table-hover" id="data-table">
                        <thead>
                            <tr>
                                {{-- <th>
                                    <div class="form-checkbox">
                                        <input type="checkbox" class="form-check-input" id="select_all"
                                            onclick="select_all()">
                                        <label class="form-check-label" for="select_all"></label>
                                    </div>
                                </th> --}}
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Auction End</th>
                                {{-- <th>Status</th> --}}
                                {{-- <th>Action</th> --}}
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
                        dom: "<'row justify-content-between table-topbar'<'col-md-2 col-sm-4 px-0'l><'col-md-2 col-sm-4 px-0'f>>tipr",
                        ajax: {
                            url: "{{ route('admin.product.index') }}",
                            type: "get",
                        },

                        columns: [
                            // {
                            //     data: 'bulk_check',
                            //     name: 'bulk_check',
                            //     orderable: false,
                            //     searchable: false
                            // },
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
                            // {
                            //     data: 'status',
                            //     name: 'status',
                            //     orderable: true,
                            //     searchable: false
                            // },
                            // {
                            //     data: 'action',
                            //     name: 'action',
                            //     orderable: false,
                            //     searchable: false
                            // },
                        ],
                    });
                }
            });

        </script>
    @endpush
@endsection