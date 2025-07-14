
@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <style>
        .ck-editor__editable_inline {
            min-height: 300px;
        }
    </style>
@endpush
@section('title', 'About Us Section 1')
@section('content')
    <div class="app-content content">
            <!-- General setting Form section start -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">About Section 1</h3>
                </div>
                <div class="card-body">
                    <form class="form" method="POST" action="{{ route('admin.cms.about-page.about-one.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" id="title" class="form-control" 
                                           value="{{ old('title', $data->title ?? '') }}"
                                           placeholder="About Title" name="title" />
                                    @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="sub_title">Sub Title</label>
                                    <input type="text" id="sub_title" class="form-control" 
                                           value="{{ old('sub_title', $data->sub_title ?? '') }}"
                                           placeholder="About Sub Title" name="sub_title" />
                                    @error('sub_title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" name="image" id="image" class="dropify" 
                                           data-default-file="{{ isset($data->image) ? asset($data->image) : '' }}">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="description">Description:</label>
                                    <textarea name="description" id="description" 
                                              class="ck-editor form-control @error('description') is-invalid @enderror">
                                        {!! old('description', $data->description ?? '') !!}
                                    </textarea>
                                    @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary mr-1">Submit</button>
                                <button type="reset" class="btn btn-outline-danger">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    </div>
@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/23.0.0/classic/ckeditor.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize dropify
            $('.dropify').dropify({
                messages: {
                    'default': 'Drag and drop a file here or click',
                    'replace': 'Drag and drop or click to replace',
                    'remove': 'Remove',
                    'error': 'Ooops, something wrong happened.'
                }
            });
            
            // Initialize CKEditor
            ClassicEditor
                .create(document.querySelector('.ck-editor'), {
                    removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 
                                    'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 
                                    'MediaEmbed'],
                    height: '500px'
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endpush
