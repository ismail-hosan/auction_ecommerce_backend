@extends('backend.app')
@section('title', 'Edit Suspicious')
@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Suspicious</h3>
                    <div>
                        <a href="{{ route('admin.suspicious.list') }}" class="btn btn-primary" type="button">
                            <i class="fa-solid fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.suspicious.update', $suspicious->id) }}">
                        @csrf
                      
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $suspicious->name) }}" 
                                           placeholder="Enter suspicious name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="active" {{ old('status', $suspicious->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $suspicious->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary mr-1">
                                    <i class="fa-solid fa-save"></i> Update
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fa-solid fa-rotate-right"></i> Reset
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('script')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
        <script>
            // Auto-generate slug when name changes
            document.getElementById('name').addEventListener('input', function() {
                const slugInput = document.getElementById('slug');
                if (slugInput) {
                    slugInput.value = this.value.toLowerCase()
                        .replace(/\s+/g, '-')     // Replace spaces with -
                        .replace(/[^\w\-]+/g, '') // Remove all non-word chars
                        .replace(/\-\-+/g, '-')   // Replace multiple - with single -
                        .replace(/^-+/, '')        // Trim - from start of text
                        .replace(/-+$/, '');       // Trim - from end of text
                }
            });
        </script>
    @endpush
@endsection
