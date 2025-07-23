@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('backend/assets/datatable/css/datatables.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
@endpush
@section('title', 'Suspicious Activity Details')
@section('content')
    <div class="app-content content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Suspicious Activity Details</h3>
                <a href="{{ route('admin.suspicious_activity_monitor.list') }}" class="btn btn-primary">Back to List</a>
            </div>
            <div class="card-body">
                <h4>Activity Details</h4>
                <p><strong>Suspicious Word:</strong> {{ $activity->name }}</p>
                <p><strong>Slug:</strong> {{ $activity->slug }}</p>
                <p><strong>Status:</strong> {{ ucfirst($activity->status) }}</p>
                @if($user)
                    <h4>User Details</h4>
                    <p><strong>Name:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    <p><strong>Banned:</strong> {{ $user->is_banned ? 'Yes' : 'No' }}</p>
                    @if(!$user->is_banned)
                        <button class="btn btn-danger" onclick="banUser({{ $activity->id }})">Ban User</button>
                    @endif
                    <h4>User Involvement</h4>
                    <h5>Bids</h5>
                    @if($involvements['bids']->isNotEmpty())
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Bid Amount</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($involvements['bids'] as $bid)
                                    <tr>
                                        <td>{{ $bid->product ? $bid->product->name : 'N/A' }}</td>
                                        <td>{{ $bid->amount }}</td>
                                        <td>{{ $bid->created_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No bids found.</p>
                    @endif
                    <h5>Bookmarks</h5>
                    @if($involvements['bookmarks']->isNotEmpty())
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($involvements['bookmarks'] as $bookmark)
                                    <tr>
                                        <td>{{ $bookmark->product ? $bookmark->product->name : 'N/A' }}</td>
                                        <td>{{ $bookmark->created_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No bookmarks found.</p>
                    @endif
                @else
                    <p>No user associated with this activity.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function banUser(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will ban the user permanently!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, ban user!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('admin/suspicious_activity_monitor/ban') }}/" + id,
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire(
                                    'Banned!',
                                    response.message,
                                    'success'
                                );
                                location.reload();
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,
                                    'error'
                                );
                            }
                        },
                        error: function (xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong',
                                'error'
                            );
                        }
                    });
                }
            });
        }
    </script>
@endpush