@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
@endpush
@section('title', 'Add Banner')
@section('content')

    <div class="app-content content">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add New Banner</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.banner.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Title -->
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="title">Title *</label>
                                    <input type="text" id="title" class="form-control" 
                                           value="{{ old('title') }}"
                                           placeholder="Banner Title" name="title" required />
                                    @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Subtitle -->
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="sub_title">Sub Title *</label>
                                    <input type="text" id="sub_title" class="form-control" 
                                           value="{{ old('sub_title') }}"
                                           placeholder="Banner Sub Title" name="sub_title" required />
                                    @error('sub_title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="category_id">Category *</label>
                                    <select name="category_id" id="category_id" class="form-control" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Button Text -->
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="button_text">Button Text *</label>
                                    <input type="text" id="button_text" class="form-control" 
                                           value="{{ old('button_text') }}"
                                           placeholder="Button Text" name="button_text" required />
                                    @error('button_text')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="image">Banner Image * (Recommended: 1920x1080px)</label>
                                    <input type="file" name="image" id="image" class="dropify" 
                                           data-allowed-file-extensions="jpg jpeg png webp"
                                           data-max-file-size="2M" required>
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary mr-1">Submit</button>
                                <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-danger">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize dropify for file upload
            $('.dropify').dropify({
                messages: {
                    'default': 'Drag and drop a file here or click',
                    'replace': 'Drag and drop or click to replace',
                    'remove': 'Remove',
                    'error': 'Oops, something went wrong.'
                },
                error: {
                    'fileSize': 'The file size is too big (2M max).',
                    'fileExtension': 'Only jpg, jpeg, png, webp files are allowed.'
                }
            });
        });
    </script>
@endpush