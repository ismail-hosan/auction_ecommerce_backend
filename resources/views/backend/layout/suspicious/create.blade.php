@extends('backend.app')

@push('style')

@endpush

@section('title', 'Create Suspicious')
@section('content')
    <div class="app-content content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Create Suspicious</h3>
                <div>
                    <a href="{{ route('admin.suspicious.list') }}" class="btn btn-primary" type="button">
                        <span>Suspicious List</span>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form class="form" method="POST" action="{{ route('admin.suspicious.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                      
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Suspicious Name" name="name" required>
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select id="status" class="form-control" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary mr-1">Submit</button>
                                <a href="{{ route('admin.suspicious.list') }}" class="btn btn-outline-danger">Cancel</a>
                            </div>
                </form>
            </div>
        </div>
    </div>
    @push('script')

    @endpush
@endsection