@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('backend/assets/datatable/css/datatables.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <style>
        .topMinusAndRight {
            top: -12px;
            right: -8px;
        }
    </style>
@endpush
@section('title', 'Category List')
@section('content')
    <div class="app-content content ">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Category List</h3>
                <div>
                    <button type='button' style='min-width: 115px;' class='btn btn-danger delete_btn d-none'
                        onclick='multi_delete()'>Bulk Delete</button>
                    <a href="{{ route('admin.category.create') }}" class="btn btn-primary" type="button">
                        <span>Add Category</span>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-4 p-4 card-datatable table-responsive pt-0">
                    <table class="table table-hover" id="data-table">
                        <thead>
                            <tr>
                                <th>
                                    <div class="form-checkbox">
                                        <input type="checkbox" class="form-check-input" id="select_all"
                                            onclick="select_all()">
                                        <label class="form-check-label" for="select_all"></label>
                                    </div>
                                </th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Trending</th>
                                <th>Popular</th>
                                <th>SubCategory</th>
                                <th>Add SubCategory</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    {{-- Subcategory Create Modal --}}
    <div class="modal fade show" id="subCreateCatModal" tabindex="-1" aria-modal="true" role="dialog"
        style="display: none;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="subCreateCatModalLabel">Create Sub Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="subCreateCatForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="category_id" id="category_idForSubCat">
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" id="title" class="form-control" value="" placeholder="Sub Category Title"
                                        name="title" autocomplete="off">
                                </div>
                                <div class="form-group ps-2 d-flex justify-content-around">
                                    <div class="form-check form-check-primary mt-4">
                                        <input class="form-check-input fs-5" type="checkbox" value="1" name="trending"
                                            id="subTrending">
                                        <label class="form-check-label fs-5" for="subTrending">Trending</label>
                                    </div>
                                    <div class="form-check form-check-primary mt-4">
                                        <input class="form-check-input fs-5" type="checkbox" value="1" name="popular"
                                            id="subPopular">
                                        <label class="form-check-label fs-5" for="subPopular">Popular</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" name="image" id="image" class="dropify">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary waves-effect"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade show" id="subEditCatModal" tabindex="-1" aria-modal="true" role="dialog" style="display: none;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="subEditCatModalLabel">Edit Sub Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="subEditCatForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="category_id" id="edit_category_id">
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="edit_title">Title <span class="text-danger">*</span></label>
                                    <input type="text" id="edit_title" class="form-control" placeholder="Sub Category Title"
                                        name="title" autocomplete="off">
                                </div>
                                <div class="form-group ps-2 d-flex justify-content-around">
                                    <div class="form-check form-check-primary mt-4">
                                        <input class="form-check-input fs-5" type="checkbox" value="1" name="trending"
                                            id="edit_trending">
                                        <label class="form-check-label fs-5" for="edit_trending">Trending</label>
                                    </div>
                                    <div class="form-check form-check-primary mt-4">
                                        <input class="form-check-input fs-5" type="checkbox" value="1" name="popular"
                                            id="edit_popular">
                                        <label class="form-check-label fs-5" for="edit_popular">Popular</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="edit_image">Image</label>
                                    <input type="file" name="image" id="edit_image" class="dropify">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    <div id="currentImageContainer" class="mt-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary waves-effect"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="{{ asset('backend/assets/datatable/js/datatables.min.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $('.dropify').dropify();
        </script>

        <script>
            let table = document.getElementById("data-table");
$(document).ready(function () {
    var searchable = [];
    var selectable = [];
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
                        columns: [0, 1, 2, 3, 4, 5, 6, 7], // Include all relevant columns
                        format: {
                            body: function (data, row, column, node) {
                                if (column === 0) { // Bulk check
                                    return '';
                                }
                                if (column === 1) { // Title
                                    return data;
                                }
                                if (column === 2) { // Image
                                    return ''; // No need to export image HTML
                                }
                                if (column === 3) { // Trending
                                    return $(node).closest('tr').data('export-trending') || 'No';
                                }
                                if (column === 4) { // Popular
                                    return $(node).closest('tr').data('export-popular') || 'No';
                                }
                                if (column === 5) { // SubCategory
                                    // Extract only the subcategory titles
                                    let subCategories = $(data).filter('.badge.text-bg-primary').map(function () {
                                        return $(this).contents().filter(function() {
                                            return this.nodeType === 3; // Get text nodes only
                                        }).text().trim();
                                    }).get().join(', ');
                                    return subCategories || 'No Sub Category';
                                }
                                if (column === 6) { // Add SubCategory
                                    return '';
                                }
                                if (column === 7) { // Status
                                    return $(node).closest('tr').data('export-status') || 'Inactive';
                                }
                                
                            }
                        }
                    }
                }
            ],
            ajax: {
                url: "{{ route('admin.category.index') }}",
                type: "get",
            },
            columns: [
                { data: 'bulk_check', name: 'bulk_check', orderable: false, searchable: false },
                { data: 'title', name: 'title', orderable: false, searchable: false },
                { data: 'image', name: 'image', orderable: false, searchable: false },
                { data: 'trending', name: 'trending', orderable: false, searchable: false },
                { data: 'popular', name: 'popular', orderable: false, searchable: false },
                { data: 'subcategory', name: 'subcategory', orderable: false, searchable: false },
                { data: 'add_subcategory', name: 'add_subcategory', orderable: false, searchable: false },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
        });

        new DataTable('#example', {
            responsive: true
        });
    }
});
            function showDeleteAlert(id) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteArticle(id);
                    }
                });
            }

            function deleteArticle(id) {
                let deleteUrl = '{{ route('admin.category.destroy', ':id') }}'.replace(':id', id);
                fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire(
                                'Deleted!',
                                'Your item has been deleted.',
                                'success'
                            );
                            var table = $('#data-table').DataTable();
                            table.row('#article-' + id).remove().draw();
                        } else {
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the article.',
                                'error'
                            );
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire(
                            'Error!',
                            'An unexpected error occurred.',
                            'error'
                        );
                    });
            }

            function showStatusChangeAlert(id) {
                event.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You want to update the status?',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                }).then((result) => {
                    if (result.isConfirmed) {
                        statusChange(id);
                    }
                });
            }

            function statusChange(id) {
                let url = '{{ route('admin.category.status', ':id') }}';
                $.ajax({
                    type: "GET",
                    url: url.replace(':id', id),
                    success: function (resp) {
                        $('#data-table').DataTable().ajax.reload();
                        if (resp.success === true) {
                            toastr.success(resp.message);
                        } else if (resp.errors) {
                            toastr.error(resp.errors[0]);
                        } else {
                            toastr.error(resp.message);
                        }
                    },
                    error: function (error) {
                        // location.reload();
                    }
                });
            }

            function multi_delete() {
                let ids = [];
                let rows;
                let dTable = $('#data-table').DataTable();
                $('.select_data:checked').each(function () {
                    ids.push($(this).val());
                    rows = dTable.rows($(this).parents('tr'));
                });
                if (ids.length == 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Error',
                        text: 'Please check at least one row of the table!',
                    });
                } else {
                    let url = "{{ route('admin.category.bulk-delete') }}";
                    bulk_delete(ids, url, rows, dTable);
                }
            }

            function addSubCategory(e, id) {
                e.preventDefault();
                $('#subCreateCatForm')[0].reset();
                $('#category_idForSubCat').val(id);
                $('#subCreateCatModal').modal('show');
            }

            $('#subCreateCatForm').submit(function (e) {
                e.preventDefault();
                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.subcategory.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            $('#subCreateCatModal').modal('hide');
                            $('#data-table').DataTable().ajax.reload();
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('An error occurred.');
                    }
                });
            });

            function deleteSubCategory(event, id) {
                event.stopPropagation();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        let url = '{{ route('admin.subcategory.destroy', ':id') }}'.replace(':id', id);
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (response) {
                                if (response.success) {
                                    $('#data-table').DataTable().ajax.reload();
                                    toastr.success(response.message);
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function (xhr) {
                                toastr.error(xhr.responseJSON.message || 'An error occurred while deleting the subcategory.');
                            }
                        });
                    }
                });
            }

            function editSubCategory(event, id) {
                event.stopPropagation();
                let url = '{{ route('admin.subcategory.edit', ':id') }}'.replace(':id', id);
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (response) {
                        if (response && response.data) {
                            $('#subEditCatForm')[0].reset();
                            $('#edit_image').dropify().data('dropify').destroy();
                            $('#edit_image').dropify();
                            $('#subEditCatForm input[name="title"]').val(response.data.title);
                            $('#subEditCatForm input[name="trending"]').prop('checked', response.data.trending == 1);
                            $('#subEditCatForm input[name="popular"]').prop('checked', response.data.popular == 1);
                            $('#subEditCatForm input[name="category_id"]').val(response.data.category_id);
                            if (response.data.image) {
                                $('#edit_image').data('dropify').settings.defaultFile = response.data.image;
                                $('#edit_image').data('dropify').init();
                            } else {
                                $('#currentImageContainer').html('<p>No image uploaded</p>');
                                $('#edit_image').data('dropify').settings.defaultFile = '';
                                $('#edit_image').data('dropify').init();
                            }
                            $('#subEditCatForm').data('subcategory-id', id);
                            $('#subEditCatModal').modal('show');
                        } else {
                            toastr.error('Invalid response format');
                        }
                    },
                    error: function (xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Failed to load subcategory data');
                    }
                });
            }

            $('#subEditCatForm').submit(function (e) {
                e.preventDefault();
                let id = $(this).data('subcategory-id');
                let url = '{{ route('admin.subcategory.update', ':id') }}'.replace(':id', id);
                let formData = new FormData(this);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#subEditCatModal').modal('hide');
                            $('#data-table').DataTable().ajax.reload();
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error(xhr.responseJSON.message || 'An error occurred while updating the subcategory.');
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection