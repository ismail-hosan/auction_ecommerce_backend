
@extends('backend.app')

@section('title', 'Banner Section.')

@section('content')
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Banner Section.</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i data-feather="home"></i></a></li>
                        <li class="breadcrumb-item"> Form Layout</li>
                        <li class="breadcrumb-item active"> Banner Section.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <h4>Banner Section.</h4>
                            </div>
                            <div class="card-body">
                                <form class="theme-form" action="{{route('cms.home-page.banner-section.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf

                                    @method('PATCH')


                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="title">Main Text :</label>
                                        <input type="text"
                                               class="form-control @error('main_text') is-invalid @enderror"
                                               placeholder="Text" name="main_text" value="{{ $data->main_text ?? "" }}">
                                        @error('main_text')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="sub_text">Sub Text :</label>
                                        <input type="text"
                                               class="form-control @error('sub_text') is-invalid @enderror"
                                               placeholder="Text" name="sub_text" value="{{ $data->sub_text ?? "" }}">
                                        @error('sub_text')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0">Button Text :</label>
                                        <input type="text"
                                               class="form-control @error('button_text') is-invalid @enderror"
                                               placeholder="Button Text" name="button_text" value="{{ $data->button_text ?? "" }}">
                                        @error('button_text')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Gallery Input --}}
                                    <div class="mb-3">
                                        <label for="gallery" class="form-label f-w-500">Gallery:</label>
                                        <input type="file"
                                               name="gallery[]"
                                               id="gallery"
                                               class="form-control dropify @error('gallery') is-invalid @enderror"
                                               multiple
                                               accept="image/*">
                                        @error('gallery')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                        @error('gallery.*')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Preview Existing Images --}}
                                    @if(isset($data) && $data->galleries->count())
                                        <div class="mb-3">
                                            <label class="form-label">Existing Images:</label>
                                            <div class="row">
                                                @foreach($data->galleries as $image)
                                                    <div class="col-md-2 mb-3">
                                                        <div class="card shadow-sm border-0" style="height: 180px;">
                                                            <div class="card-body p-2 d-flex flex-column justify-content-between align-items-center" style="height: 100%;">
                                                                <img src="{{ asset($image->gallery) }}"
                                                                     alt="Gallery Image"
                                                                     class="img-fluid mb-2"
                                                                     style="height: 100px; width: 100%; object-fit: cover; border-radius: 6px;">
                                                                <div>
                                                                    <input type="checkbox" name="delete_gallery[]" value="{{ $image->id }}">
                                                                    <label class="small text-muted">Delete</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif


                                    <div class="card-footer text-end">
                                        <button class="btn btn-primary">Submit</button>
                                        <a href="{{ route('cms.home-page.banner-section') }}" class="btn btn-warning">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
@endsection



