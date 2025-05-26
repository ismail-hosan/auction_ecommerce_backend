@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
@endpush
@section('title', 'Category Edit')
@section('content')
    <div class="app-content content ">
        <!-- General setting Form section start -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Category Edit</h3>
                <div>
                    <a href="{{ route('admin.category.index') }}" class="btn btn-primary" type="button">
                        <span>Category List</span>
                    </a>
                </div>

            </div>
            <div class="card-body">
                <form class="form" method="POST"
                    action="{{ route('admin.category.update', ['category' => $category->id]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" id="title" class="form-control"
                                    value="{{ old('title', $category->title) }}" placeholder="Category Title"
                                    name="title" />
                                @error('title')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group ps-2">
                                <div class="form-check form-check-primary mt-4">
                                    <input class="form-check-input fs-5" type="checkbox" value="1" name="trending"
                                        id="trending" {{ old('trending', $category->trending) ? 'checked' : '' }}>
                                    <label class="form-check-label fs-5" for="trending">Trending</label>
                                </div>
                                @error('trending')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group ps-2">
                                <div class="form-check form-check-primary mt-4">
                                    <input class="form-check-input fs-5" type="checkbox" value="1" name="popular"
                                        id="popular" {{ old('popular', $category->popular) ? 'checked' : '' }}>
                                    <label class="form-check-label fs-5" for="popular">Popular</label>
                                </div>
                                @error('trending')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="image">Image</label>
                                <input type="file" name="image" id="image" class="dropify"
                                    data-default-file="{{ asset($category->image) }}">
                                @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary mr-1">Submit</button>
                            <a href="{{ route('admin.category.index') }}" class="btn btn-outline-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>

        <script>
            $('.dropify').dropify();
        </script>
    @endpush
@endsection
